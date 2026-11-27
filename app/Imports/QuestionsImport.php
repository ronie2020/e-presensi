<?php

namespace App\Imports;

use App\Models\CbtQuestion;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class QuestionsImport implements ToCollection, WithHeadingRow
{
    protected $target_id;
    protected $is_bank;

    // Tambahkan parameter $is_bank dengan default false
    public function __construct($target_id, $is_bank = false)
    {
        $this->target_id = $target_id;
        $this->is_bank = $is_bank;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Jika kolom 'soal' kosong pada baris ini, lewati (skip)
            if (!isset($row['soal']) || empty(trim($row['soal']))) {
                continue;
            }

            // Menyusun opsi jawaban ke dalam bentuk array (JSON)
            $rawOptions = [
                'A' => $row['opsi_a'] ?? '',
                'B' => $row['opsi_b'] ?? '',
                'C' => $row['opsi_c'] ?? '',
                'D' => $row['opsi_d'] ?? '',
                'E' => $row['opsi_e'] ?? '',
            ];

            // Membersihkan nilai yang null agar tidak tersimpan sebagai null di array
            $options = array_filter($rawOptions, function ($value) {
                return !is_null($value) && trim((string) $value) !== '';
            });

            // Deteksi tipe soal: jika ada kolom 'tipe' gunakan itu, jika opsi kosong maka otomatis essay
            $explicitType = strtolower(trim((string) ($row['tipe'] ?? $row['type'] ?? '')));
            if (in_array($explicitType, ['choice', 'complex', 'essay', 'true_false', 'matching'])) {
                $questionType = $explicitType;
            } else {
                $questionType = empty($options) ? 'essay' : 'choice';
            }

            $rawAnswer = trim((string) ($row['jawaban'] ?? $row['kunci'] ?? ''));
            $scoreWeight = (int) ($row['bobot'] ?? 2);
            if ($scoreWeight < 1) {
                $scoreWeight = 2;
            }
            $poinPerItem = isset($row['poin_per_item']) && is_numeric($row['poin_per_item'])
                ? (float) $row['poin_per_item']
                : 0;

            if ($questionType === 'complex') {
                $keys = array_values(array_filter(array_map(function ($item) {
                    return strtoupper(trim($item));
                }, explode(',', $rawAnswer)), fn($v) => in_array($v, ['A', 'B', 'C', 'D', 'E'])));

                if (empty($keys)) {
                    $keys = ['A'];
                }

                if ($poinPerItem > 0) {
                    $options['points_per_answer'] = $poinPerItem;
                    $scoreWeight = max(1, (int) round($poinPerItem * count($keys)));
                }

                $correctAnswer = json_encode($keys);
            } elseif ($questionType === 'true_false') {
                $statements = array_values(array_map(fn($v) => trim((string) $v), $options));

                if (!empty($statements)) {
                    // Format Baru: Multi-Pernyataan (Pernyataan 1..5 di opsi_a..opsi_e)
                    $keyParts = array_values(array_map('trim', explode(',', $rawAnswer)));
                    $correctMap = [];
                    foreach ($statements as $idx => $stmtText) {
                        $val = strtolower((string) ($keyParts[$idx] ?? 'true'));
                        $isTrue = in_array($val, ['b', 'benar', 'true', '1', 'y', 'ya', 'a']);
                        $correctMap[(string) $idx] = $isTrue ? 'true' : 'false';
                    }

                    $options = ['statements' => $statements];
                    if ($poinPerItem > 0) {
                        $options['points_per_statement'] = $poinPerItem;
                        $scoreWeight = max(1, (int) round($poinPerItem * count($statements)));
                    }
                    $correctAnswer = json_encode($correctMap);
                } else {
                    // Format Lama: 1 Pernyataan Tunggal (A = Benar, B = Salah)
                    $options = ['A' => 'Benar', 'B' => 'Salah'];
                    $lowerAns = strtolower($rawAnswer);
                    $correctAnswer = in_array($lowerAns, ['b', 'salah', 'false', '0']) ? 'B' : 'A';
                }
            } elseif ($questionType === 'choice') {
                $correctAnswer = $rawAnswer !== '' ? strtoupper($rawAnswer) : 'A';
            } else {
                $correctAnswer = $rawAnswer;
            }

            // Menyimpan baris soal ke dalam Database sesuai target (Bank atau Ujian)
            CbtQuestion::create([
                'cbt_exam_id'          => $this->is_bank ? null : $this->target_id,
                'cbt_question_bank_id' => $this->is_bank ? $this->target_id : null,
                'question_type'        => $questionType,
                'question_text'        => $row['soal'],
                'options'              => $options,
                'correct_answer'       => $correctAnswer,
                'score_weight'         => $scoreWeight,
                'tags'                 => isset($row['materi_kd']) && trim((string) $row['materi_kd']) !== '' ? trim((string) $row['materi_kd']) : null,
            ]);
        }
    }
}