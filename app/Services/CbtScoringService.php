<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class CbtScoringService
{
    /**
     * Hitung skor mentah dan status kebenaran untuk satu butir jawaban siswa.
     *
     * @param  object  $question  Model/stdClass CbtQuestion
     * @param  mixed   $rawAnswer Jawaban siswa (string/array/JSON)
     * @return array{score: float, is_correct: bool}
     */
    public function scoreQuestion($question, $rawAnswer): array
    {
        $type = $question->question_type ?? 'choice';
        $weight = (float) ($question->score_weight ?? 0);
        $studentAns = is_string($rawAnswer) ? trim($rawAnswer) : '';
        $correctAns = is_string($question->correct_answer) ? trim($question->correct_answer) : '';

        if ($type === 'choice') {
            $isCorrect = ($correctAns !== '' && strcasecmp($studentAns, $correctAns) === 0);
            return [
                'score' => $isCorrect ? $weight : 0.0,
                'is_correct' => $isCorrect,
            ];
        }

        if ($type === 'true_false') {
            $correctMap = is_array($question->correct_answer)
                ? $question->correct_answer
                : json_decode($correctAns, true);

            if (is_array($correctMap) && !empty($correctMap)) {
                $studentMap = is_array($rawAnswer)
                    ? $rawAnswer
                    : json_decode((string) $rawAnswer, true);
                if (!is_array($studentMap)) {
                    $studentMap = [];
                }

                $totalStatements = count($correctMap);
                $correctCount = 0;
                foreach ($correctMap as $idx => $expected) {
                    $given = $studentMap[$idx] ?? ($studentMap[(string) $idx] ?? null);
                    if ($given !== null && strcasecmp((string) $given, (string) $expected) === 0) {
                        $correctCount++;
                    }
                }

                $earned = round($weight * ($correctCount / $totalStatements), 2);
                return [
                    'score' => $earned,
                    'is_correct' => ($correctCount === $totalStatements),
                ];
            }

            // Format lama: 1 pernyataan tunggal ('A' atau 'B')
            $isCorrect = ($correctAns !== '' && strcasecmp($studentAns, $correctAns) === 0);
            return [
                'score' => $isCorrect ? $weight : 0.0,
                'is_correct' => $isCorrect,
            ];
        }

        if (in_array($type, ['complex', 'multiple_choice', 'multiple_select'], true)) {
            $studentDec = is_array($rawAnswer) ? $rawAnswer : json_decode((string) $rawAnswer, true);
            $correctDec = is_array($question->correct_answer)
                ? $question->correct_answer
                : json_decode($correctAns, true);

            if (!is_array($studentDec)) {
                $studentDec = !empty($rawAnswer) ? [trim((string) $rawAnswer)] : [];
            }
            if (!is_array($correctDec)) {
                $correctDec = !empty($question->correct_answer) ? [trim((string) $question->correct_answer)] : [];
            }

            $totalKeys = count($correctDec);
            if ($totalKeys <= 0) {
                return ['score' => 0.0, 'is_correct' => false];
            }

            $opts = is_string($question->options)
                ? (json_decode($question->options, true) ?? [])
                : (is_array($question->options) ? $question->options : []);

            $pointsPerKey = (isset($opts['points_per_answer']) && (float) $opts['points_per_answer'] > 0)
                ? (float) $opts['points_per_answer']
                : ($weight / $totalKeys);

            // Pastikan jumlah pilihan yang dinilai tidak melebihi batas maksimal (jumlah kunci)
            $studentDec = array_values(array_unique(array_map('strval', $studentDec)));
            if (count($studentDec) > $totalKeys) {
                $studentDec = array_slice($studentDec, 0, $totalKeys);
            }

            $correctSelected = count(array_intersect($studentDec, $correctDec));
            $wrongSelected = count(array_diff($studentDec, $correctDec));

            // Pembatasan maksimal centang dilakukan di UI; hitung hanya pilihan yang benar
            $earned = round(min($correctSelected, $totalKeys) * $pointsPerKey, 2);

            return [
                'score' => $earned,
                'is_correct' => ($correctSelected === $totalKeys && $wrongSelected === 0),
            ];
        }

        if ($type === 'matching') {
            $keyMap = is_array($question->correct_answer)
                ? $question->correct_answer
                : (json_decode($correctAns, true) ?? []);
            $studentMap = is_array($rawAnswer)
                ? $rawAnswer
                : (json_decode($studentAns, true) ?? []);

            if (is_array($keyMap)) {
                ksort($keyMap);
            }
            if (is_array($studentMap)) {
                ksort($studentMap);
            }

            $isCorrect = (!empty($keyMap) && $keyMap == $studentMap);
            return [
                'score' => $isCorrect ? $weight : 0.0,
                'is_correct' => $isCorrect,
            ];
        }

        if ($type === 'essay') {
            $isCorrect = ($correctAns !== '' && strcasecmp($studentAns, $correctAns) === 0);
            return [
                'score' => $isCorrect ? $weight : 0.0,
                'is_correct' => $isCorrect,
            ];
        }

        return ['score' => 0.0, 'is_correct' => false];
    }

    /**
     * Hitung total bobot maksimal soal untuk ujian (memperhatikan question_limit jika aktif).
     *
     * @param  object    $exam
     * @param  int|null  $sessionId
     * @return float
     */
    public function getMaxPossibleWeight($exam, ?int $sessionId = null): float
    {
        $query = DB::table('cbt_questions')->where('cbt_exam_id', $exam->id);

        if (isset($exam->question_limit) && (int) $exam->question_limit > 0) {
            if (!empty($exam->randomize_questions) && $sessionId) {
                $query->inRandomOrder($sessionId);
            } else {
                $query->orderBy('id', 'asc');
            }
            $query->take((int) $exam->question_limit);
            return (float) $query->get(['score_weight'])->sum('score_weight');
        }

        return (float) $query->sum('score_weight');
    }

    /**
     * Konversi total poin mentah siswa ke skala standar 0 - 100.
     */
    public function normalizeScore(float $rawTotal, float $maxWeight): float
    {
        if ($maxWeight <= 0) {
            return 0.0;
        }

        $converted = round(($rawTotal / $maxWeight) * 100, 2);
        return max(0.0, min(100.0, $converted));
    }

    /**
     * Nilai seluruh jawaban siswa pada sesi ujian, simpan rincian skor per soal,
     * dan simpan nilai akhir skala 0-100 ke cbt_student_exams.
     */
    public function gradeAndFinishSession($session, $exam): float
    {
        $studentAnswers = DB::table('cbt_student_answers')
            ->where('cbt_student_exam_id', $session->id)
            ->get();

        $questions = DB::table('cbt_questions')
            ->where('cbt_exam_id', $exam->id)
            ->get()
            ->keyBy('id');

        $rawTotalScore = 0.0;
        $answerIds = [];
        $scoreCases = '';
        $correctCases = '';
        $scoreBindings = [];
        $correctBindings = [];
        $now = now();

        foreach ($studentAnswers as $ans) {
            if (!isset($questions[$ans->cbt_question_id])) {
                continue;
            }

            $q = $questions[$ans->cbt_question_id];
            $result = $this->scoreQuestion($q, $ans->answer);

            $rawTotalScore += $result['score'];
            $ansId = (int) $ans->id;
            $answerIds[] = $ansId;

            $scoreCases .= 'WHEN ? THEN ? ';
            $scoreBindings[] = $ansId;
            $scoreBindings[] = $result['score'];

            $correctCases .= 'WHEN ? THEN ? ';
            $correctBindings[] = $ansId;
            $correctBindings[] = $result['is_correct'] ? 1 : 0;
        }

        if (isset($exam->question_limit) && (int) $exam->question_limit > 0) {
            $maxWeight = $this->getMaxPossibleWeight($exam, (int) $session->id);
        } else {
            $maxWeight = (float) $questions->sum('score_weight');
        }
        $finalScore = $this->normalizeScore($rawTotalScore, $maxWeight);

        DB::transaction(function () use ($answerIds, $scoreCases, $correctCases, $scoreBindings, $correctBindings, $now, $session, $finalScore) {
            // Update seluruh skor jawaban dalam 1 query batch (menghindari N query UPDATE saat submit serentak)
            if (!empty($answerIds)) {
                $placeholders = implode(',', array_fill(0, count($answerIds), '?'));
                $sql = "UPDATE cbt_student_answers SET score = CASE id {$scoreCases} END, is_correct = CASE id {$correctCases} END, updated_at = ? WHERE id IN ({$placeholders})";
                $bindings = array_merge($scoreBindings, $correctBindings, [$now], $answerIds);
                DB::update($sql, $bindings);
            }

            DB::table('cbt_student_exams')
                ->where('id', $session->id)
                ->update([
                    'status' => 'finished',
                    'total_score' => $finalScore,
                    'finished_at' => $now,
                    'updated_at' => $now,
                ]);
        });

        return $finalScore;
    }

    /**
     * Hitung ulang nilai akhir skala 0-100 dari rincian skor jawaban yang tersimpan (misal setelah koreksi essay).
     */
    public function recalculateSessionTotal(int $sessionId, $exam): float
    {
        $allAnswers = DB::table('cbt_student_answers')
            ->join('cbt_questions', 'cbt_student_answers.cbt_question_id', '=', 'cbt_questions.id')
            ->where('cbt_student_answers.cbt_student_exam_id', $sessionId)
            ->select('cbt_student_answers.score', 'cbt_student_answers.is_correct', 'cbt_questions.score_weight')
            ->get();

        $rawTotalScore = 0.0;
        foreach ($allAnswers as $ans) {
            if (!is_null($ans->score)) {
                $rawTotalScore += (float) $ans->score;
            } elseif ($ans->is_correct) {
                $rawTotalScore += (float) $ans->score_weight;
            }
        }

        $maxWeight = $this->getMaxPossibleWeight($exam, $sessionId);
        $finalScore = $this->normalizeScore($rawTotalScore, $maxWeight);

        DB::table('cbt_student_exams')
            ->where('id', $sessionId)
            ->update([
                'total_score' => $finalScore,
                'updated_at' => now(),
            ]);

        return $finalScore;
    }
}
