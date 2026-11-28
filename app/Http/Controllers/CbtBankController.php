<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CbtBankFolder;
use App\Models\CbtQuestionBank;
use App\Models\CbtQuestion;
use App\Models\CbtExam;
use App\Models\Subject;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str; 
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB; 
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\QuestionsImport; // <-- Diperbaiki agar sesuai dengan panggilan Excel::import
use App\Exports\QuestionTemplateExport;

class CbtBankController extends Controller
{
    // =========================================================================
    // 1. MANAJEMEN FOLDER BANK SOAL
    // =========================================================================

    public function indexFolder(Request $request)
    {
        $query = CbtBankFolder::withCount('banks');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $bankFolders = $query->orderBy('created_at', 'desc')
            ->paginate(12)
            ->withQueryString();
            
        return view('cbt.bank.index', compact('bankFolders'));
    }

    public function storeFolder(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        CbtBankFolder::create([
            'name' => $request->name,
            'description' => $request->description,
            'author_id' => Auth::id(),
        ]);

        return back()->with('success', 'Folder Bank Soal berhasil dibuat!');
    }

    public function updateFolder(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string'
        ]);

        $folder = CbtBankFolder::findOrFail($id);
        $folder->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Informasi Folder berhasil diperbarui!');
    }

    public function destroyFolder($id)
    {
        $folder = CbtBankFolder::findOrFail($id);
        $folder->delete(); // Pastikan cascade di DB berjalan
        return back()->with('success', 'Folder beserta seluruh isinya berhasil dihapus!');
    }

    // =========================================================================
    // 2. MANAJEMEN MAPEL DI DALAM FOLDER
    // =========================================================================

    public function showFolder(Request $request, $id)
    {
        $folder = CbtBankFolder::findOrFail($id);
        
        $baseQuery = CbtQuestionBank::where('cbt_bank_folder_id', $id);
        $totalQuestions = CbtQuestion::whereIn('cbt_question_bank_id', (clone $baseQuery)->pluck('id'))->count();

        $query = (clone $baseQuery)->withCount('questions');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('subject_name', 'like', "%{$search}%");
            });
        }

        $banks = $query->orderBy('created_at', 'desc')
            ->paginate(12)
            ->withQueryString();

        return view('cbt.bank.show', compact('folder', 'banks', 'totalQuestions'));
    }

    public function createBank($folder_id)
    {
        $folder = CbtBankFolder::findOrFail($folder_id);
        $subjects = Subject::orderBy('order', 'asc')->get();

        return view('cbt.bank.create', compact('folder_id', 'folder', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'folder_id' => 'required|exists:cbt_bank_folders,id',
            'title' => 'required|string|max:255',
            'subject_name' => 'required|string',
            'class_level' => 'required',
        ]);

        CbtQuestionBank::create([
            'cbt_bank_folder_id' => $request->folder_id,
            'code' => strtoupper(Str::random(6)),
            'title' => $request->title,
            'subject_name' => $request->subject_name,
            'class_level' => $request->class_level,
            'author_id' => Auth::id(),
        ]);

        return redirect()->route('bank.show', $request->folder_id)
                         ->with('success', 'Bank Soal Mapel berhasil ditambahkan ke dalam folder!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subject_name' => 'required|string',
            'class_level' => 'required',
            'cbt_bank_folder_id' => 'required|exists:cbt_bank_folders,id',
        ]);

        $bank = CbtQuestionBank::findOrFail($id);
        $bank->update([
            'title' => $request->title,
            'subject_name' => $request->subject_name,
            'class_level' => $request->class_level,
            'cbt_bank_folder_id' => $request->cbt_bank_folder_id,
        ]);

        return back()->with('success', 'Informasi Bank Soal diperbarui!');
    }

    public function destroy($id)
    {
        $bank = CbtQuestionBank::with('questions')->findOrFail($id);
        $folder_id = $bank->cbt_bank_folder_id; 
        
        foreach ($bank->questions as $question) {
            if ($question->question_image && Storage::exists('public/' . $question->question_image)) {
                Storage::delete('public/' . $question->question_image);
            }
            $opts = is_string($question->options) ? json_decode($question->options, true) : ($question->options ?? []);
            foreach(['A', 'B', 'C', 'D', 'E'] as $opt) {
                if(isset($opts["image_$opt"]) && Storage::exists('public/' . $opts["image_$opt"])) {
                    Storage::delete('public/' . $opts["image_$opt"]);
                }
            }
            if(isset($opts['pairs'])) {
                foreach($opts['pairs'] as $pair) {
                    if(isset($pair['left_image']) && Storage::exists('public/' . $pair['left_image'])) Storage::delete('public/' . $pair['left_image']);
                    if(isset($pair['right_image']) && Storage::exists('public/' . $pair['right_image'])) Storage::delete('public/' . $pair['right_image']);
                }
            }
        }

        $bank->delete();
        return back()->with('success', 'Bank soal mapel berhasil dihapus.');
    }

    // =========================================================================
    // 3. MANAJEMEN BUTIR SOAL 
    // =========================================================================
       
    public function manage($id)
    {
        $bank = CbtQuestionBank::with('questions')->findOrFail($id);
        $totalPoints = $bank->questions->sum('score_weight');       

        return view('cbt.bank.questions', compact('bank', 'totalPoints'));
    }

    public function storeQuestion(Request $request, $bank_id)
    {
        $request->validate([
            'question_type' => 'required|in:choice,complex,essay,true_false,matching',
            'question_text' => 'required',
            'score_weight' => 'required|integer|min:1',
            'question_image' => 'nullable|image|max:2048',
            'question_audio' => 'nullable|file|mimes:mp3,wav,m4a,ogg|max:15360'
        ]);

        $imagePath = null;
        if ($request->hasFile('question_image')) {
            $imagePath = $request->file('question_image')->store('soal', 'public');
        }

        $audioPath = null;
        if ($request->hasFile('question_audio')) {
            $audioPath = $request->file('question_audio')->store('audio_soal', 'public');
        }

        $type = $request->question_type;
        $options = [];
        $correctAnswer = '';
        $finalScoreWeight = (int) $request->score_weight;

        if ($type === 'choice') {
            $request->validate(['correct_answer' => 'required']);
            
            $options = [
                'A' => $request->option_A, 'B' => $request->option_B, 
                'C' => $request->option_C, 'D' => $request->option_D, 'E' => $request->option_E
            ];
            
            foreach(['A', 'B', 'C', 'D', 'E'] as $opt) {
                if ($request->hasFile("image_$opt")) {
                    $options["image_$opt"] = $request->file("image_$opt")->store('soal', 'public');
                }
            }
            
            $options = array_filter($options, fn($v) => !is_null($v) && $v !== '');
            $correctAnswer = $request->correct_answer;

        } elseif ($type === 'complex') {
            $request->validate(['complex_answers' => 'required|array|min:1']);
            
            $options = [
                'A' => $request->option_A, 'B' => $request->option_B, 
                'C' => $request->option_C, 'D' => $request->option_D, 'E' => $request->option_E
            ];
            
            foreach(['A', 'B', 'C', 'D', 'E'] as $opt) {
                if ($request->hasFile("image_$opt")) {
                    $options["image_$opt"] = $request->file("image_$opt")->store('soal', 'public');
                }
            }
            
            $options = array_filter($options, fn($v) => !is_null($v) && $v !== '');
            $complexKeys = array_values((array)$request->complex_answers);
            $correctAnswer = json_encode($complexKeys);

            if ($request->filled('points_per_answer') && (float)$request->points_per_answer > 0) {
                $ppa = (float) $request->points_per_answer;
                $options['points_per_answer'] = $ppa;
                $finalScoreWeight = max(1, (int) round($ppa * count($complexKeys)));
            }

        } elseif ($type === 'true_false') {
            if ($request->has('statements') && is_array($request->statements)) {
                $statements = [];
                $correctMap = [];
                $rawKeys = $request->input('statement_keys', []);
                $idx = 0;
                foreach ($request->statements as $i => $stmtText) {
                    $trimmed = trim((string) $stmtText);
                    if ($trimmed !== '') {
                        $statements[] = $trimmed;
                        $rawK = strtolower((string) ($rawKeys[$i] ?? 'true'));
                        $correctMap[(string) $idx] = in_array($rawK, ['true', 'a', 'benar', '1']) ? 'true' : 'false';
                        $idx++;
                    }
                }
                if (empty($statements)) {
                    $autoText = trim(html_entity_decode(strip_tags((string) $request->question_text), ENT_QUOTES, 'UTF-8'));
                    $statements[] = $autoText !== '' ? $autoText : 'Pernyataan 1';
                    $firstKey = strtolower((string) ($rawKeys[0] ?? 'true'));
                    $correctMap['0'] = in_array($firstKey, ['true', 'a', 'benar', '1']) ? 'true' : 'false';
                }
                $options = ['statements' => $statements];
                if ($request->filled('points_per_statement') && (float)$request->points_per_statement > 0) {
                    $pps = (float) $request->points_per_statement;
                    $options['points_per_statement'] = $pps;
                    $finalScoreWeight = max(1, (int) round($pps * count($statements)));
                }
                $correctAnswer = json_encode($correctMap);
            } else {
                $request->validate(['correct_answer' => 'required']);
                $options = ['A' => 'Benar', 'B' => 'Salah'];
                $correctAnswer = $request->correct_answer;
            }

        } elseif ($type === 'matching') {
            $pairs = [];
            $correctMap = [];
            if($request->has('matches')) {
                foreach($request->matches as $index => $match) {
                    $leftText = $match['left'] ?? '';
                    $rightText = $match['right'] ?? '';
                    
                    $leftImgPath = null;
                    $rightImgPath = null;

                    if ($request->hasFile("matches.$index.left_image")) {
                        $leftImgPath = $request->file("matches.$index.left_image")->store('soal', 'public');
                    }
                    if ($request->hasFile("matches.$index.right_image")) {
                        $rightImgPath = $request->file("matches.$index.right_image")->store('soal', 'public');
                    }

                    if(!empty($leftText) || !empty($rightText) || $leftImgPath || $rightImgPath) {
                        $pairs[] = [
                            'left' => $leftText, 'right' => $rightText,
                            'left_image' => $leftImgPath, 'right_image' => $rightImgPath
                        ];
                        
                        $keyLeft = !empty($leftText) ? $leftText : 'IMG_LEFT_'.$index;
                        $keyRight = !empty($rightText) ? $rightText : 'IMG_RIGHT_'.$index;
                        $correctMap[$keyLeft] = $keyRight;
                    }
                }
            }
            $options = ['pairs' => $pairs]; 
            $correctAnswer = json_encode($correctMap);

        } elseif ($type === 'essay') {
            $options = []; 
            $correctAnswer = $request->correct_answer ?? ''; 
        }

        CbtQuestion::create([
            'cbt_question_bank_id' => $bank_id,
            'cbt_exam_id' => null, 
            'question_type' => $type,
            'question_text' => $request->question_text,
            'question_image' => $imagePath,
            'audio_path' => $audioPath,
            'audio_play_limit' => $request->input('audio_play_limit', 2),
            'options' => $options, 
            'correct_answer' => $correctAnswer,
            'score_weight' => $finalScoreWeight,
            'tags' => $request->tags,
            'difficulty' => $request->input('difficulty', 'sedang'),
            'bloom_taxonomy' => $request->input('bloom_taxonomy', 'C2')
        ]);

        return back()->with('success', 'Soal berhasil ditambahkan ke Bank!');
    }

    public function updateQuestion(Request $request, $id)
    {
        $question = CbtQuestion::findOrFail($id);
        
        $request->validate([
            'question_text' => 'required',
            'score_weight' => 'required|integer|min:1',
        ]);

        if ($request->has('delete_image') && $request->delete_image == 'true') {
            if ($question->question_image && Storage::exists('public/' . $question->question_image)) {
                Storage::delete('public/' . $question->question_image);
            }
            $question->question_image = null;
        }
        if ($request->hasFile('question_image')) {
            if ($question->question_image && Storage::exists('public/' . $question->question_image)) {
                Storage::delete('public/' . $question->question_image);
            }
            $question->question_image = $request->file('question_image')->store('soal', 'public');
        }

        if ($request->has('delete_audio') && $request->delete_audio == 'true') {
            if ($question->audio_path && Storage::exists('public/' . $question->audio_path)) {
                Storage::delete('public/' . $question->audio_path);
            }
            $question->audio_path = null;
        }
        if ($request->hasFile('question_audio')) {
            if ($question->audio_path && Storage::exists('public/' . $question->audio_path)) {
                Storage::delete('public/' . $question->audio_path);
            }
            $question->audio_path = $request->file('question_audio')->store('audio_soal', 'public');
        }
        if ($request->filled('audio_play_limit')) {
            $question->audio_play_limit = (int) $request->audio_play_limit;
        }

        $type = $request->question_type ?? $question->question_type;
        $options = [];
        $correctAnswer = '';
        $finalScoreWeight = (int) $request->score_weight;

        if ($type === 'choice') {
            $options = [
                'A' => $request->option_A, 'B' => $request->option_B, 
                'C' => $request->option_C, 'D' => $request->option_D, 'E' => $request->option_E
            ];

            $oldOptions = is_string($question->options) ? json_decode($question->options, true) : ($question->options ?? []);

            foreach(['A', 'B', 'C', 'D', 'E'] as $opt) {
                $imgKey = "image_$opt";
                $deleteKey = "delete_image_$opt";

                if (isset($oldOptions[$imgKey])) {
                    $options[$imgKey] = $oldOptions[$imgKey];
                }

                if (($request->has($deleteKey) && $request->$deleteKey == 'true') || $request->hasFile($imgKey)) {
                    if (isset($oldOptions[$imgKey]) && Storage::exists('public/' . $oldOptions[$imgKey])) {
                        Storage::delete('public/' . $oldOptions[$imgKey]);
                    }
                    unset($options[$imgKey]); 
                }

                if ($request->hasFile($imgKey)) {
                    $options[$imgKey] = $request->file($imgKey)->store('soal', 'public');
                }
            }

            $options = array_filter($options, fn($v) => !is_null($v) && $v !== '');
            $correctAnswer = $request->correct_answer;

        } elseif ($type === 'complex') {
            $options = [
                'A' => $request->option_A, 'B' => $request->option_B, 
                'C' => $request->option_C, 'D' => $request->option_D, 'E' => $request->option_E
            ];

            $oldOptions = is_string($question->options) ? json_decode($question->options, true) : ($question->options ?? []);

            foreach(['A', 'B', 'C', 'D', 'E'] as $opt) {
                $imgKey = "image_$opt";
                $deleteKey = "delete_image_$opt";

                if (isset($oldOptions[$imgKey])) {
                    $options[$imgKey] = $oldOptions[$imgKey];
                }

                if (($request->has($deleteKey) && $request->$deleteKey == 'true') || $request->hasFile($imgKey)) {
                    if (isset($oldOptions[$imgKey]) && Storage::exists('public/' . $oldOptions[$imgKey])) {
                        Storage::delete('public/' . $oldOptions[$imgKey]);
                    }
                    unset($options[$imgKey]); 
                }

                if ($request->hasFile($imgKey)) {
                    $options[$imgKey] = $request->file($imgKey)->store('soal', 'public');
                }
            }

            $options = array_filter($options, fn($v) => !is_null($v) && $v !== '');
            $complexKeys = array_values((array)$request->complex_answers);
            $correctAnswer = json_encode($complexKeys);

            if ($request->filled('points_per_answer') && (float)$request->points_per_answer > 0 && count($complexKeys) > 0) {
                $ppa = (float) $request->points_per_answer;
                $options['points_per_answer'] = $ppa;
                $finalScoreWeight = max(1, (int) round($ppa * count($complexKeys)));
            }

        } elseif ($type === 'true_false') {
            if ($request->has('statements') && is_array($request->statements)) {
                $statements = [];
                $correctMap = [];
                $rawKeys = $request->input('statement_keys', []);
                $idx = 0;
                foreach ($request->statements as $i => $stmtText) {
                    $trimmed = trim((string) $stmtText);
                    if ($trimmed !== '') {
                        $statements[] = $trimmed;
                        $rawK = strtolower((string) ($rawKeys[$i] ?? 'true'));
                        $correctMap[(string) $idx] = in_array($rawK, ['true', 'a', 'benar', '1']) ? 'true' : 'false';
                        $idx++;
                    }
                }
                if (empty($statements)) {
                    $autoText = trim(html_entity_decode(strip_tags((string) $request->question_text), ENT_QUOTES, 'UTF-8'));
                    $statements[] = $autoText !== '' ? $autoText : 'Pernyataan 1';
                    $firstKey = strtolower((string) ($rawKeys[0] ?? 'true'));
                    $correctMap['0'] = in_array($firstKey, ['true', 'a', 'benar', '1']) ? 'true' : 'false';
                }
                $options = ['statements' => $statements];
                if ($request->filled('points_per_statement') && (float)$request->points_per_statement > 0) {
                    $pps = (float) $request->points_per_statement;
                    $options['points_per_statement'] = $pps;
                    $finalScoreWeight = max(1, (int) round($pps * count($statements)));
                }
                $correctAnswer = json_encode($correctMap);
            } else {
                $options = ['A' => 'Benar', 'B' => 'Salah'];
                $correctAnswer = $request->correct_answer;
            }

        } elseif ($type === 'matching') {
            $pairs = [];
            $correctMap = [];
            
            $oldOptions = is_string($question->options) ? json_decode($question->options, true) : ($question->options ?? []);
            $oldPairs = $oldOptions['pairs'] ?? [];

            if($request->has('matches')) {
                foreach($request->matches as $index => $match) {
                    $leftText = $match['left'] ?? '';
                    $rightText = $match['right'] ?? '';
                    
                    $leftImgPath = null;
                    $rightImgPath = null;

                    if (isset($oldPairs[$index]['left_image'])) {
                        $leftImgPath = $oldPairs[$index]['left_image']; 
                    }
                    if ((isset($match['delete_left_image']) && $match['delete_left_image'] == 'true') || $request->hasFile("matches.$index.left_image")) {
                        if ($leftImgPath && Storage::exists('public/' . $leftImgPath)) Storage::delete('public/' . $leftImgPath);
                        $leftImgPath = null;
                    }
                    if ($request->hasFile("matches.$index.left_image")) {
                        $leftImgPath = $request->file("matches.$index.left_image")->store('soal', 'public');
                    }

                    if (isset($oldPairs[$index]['right_image'])) {
                        $rightImgPath = $oldPairs[$index]['right_image'];
                    }
                    if ((isset($match['delete_right_image']) && $match['delete_right_image'] == 'true') || $request->hasFile("matches.$index.right_image")) {
                        if ($rightImgPath && Storage::exists('public/' . $rightImgPath)) Storage::delete('public/' . $rightImgPath);
                        $rightImgPath = null;
                    }
                    if ($request->hasFile("matches.$index.right_image")) {
                        $rightImgPath = $request->file("matches.$index.right_image")->store('soal', 'public');
                    }

                    if(!empty($leftText) || !empty($rightText) || $leftImgPath || $rightImgPath) {
                        $pairs[] = [
                            'left' => $leftText, 'right' => $rightText,
                            'left_image' => $leftImgPath, 'right_image' => $rightImgPath
                        ];
                        
                        $keyLeft = !empty($leftText) ? $leftText : 'IMG_LEFT_'.$index;
                        $keyRight = !empty($rightText) ? $rightText : 'IMG_RIGHT_'.$index;
                        $correctMap[$keyLeft] = $keyRight;
                    }
                }
            }
            $options = ['pairs' => $pairs];
            $correctAnswer = json_encode($correctMap);

        } elseif ($type === 'essay') {
            $options = []; 
            $correctAnswer = $request->correct_answer ?? '';
        }

        $question->update([
            'question_type' => $type,
            'question_text' => $request->question_text,
            'question_image' => $question->question_image, 
            'audio_path' => $question->audio_path,
            'audio_play_limit' => $question->audio_play_limit ?? 2,
            'options' => $options,
            'correct_answer' => $correctAnswer,
            'score_weight' => $finalScoreWeight,
            'tags' => $request->tags,
            'difficulty' => $request->input('difficulty', 'sedang'),
            'bloom_taxonomy' => $request->input('bloom_taxonomy', 'C2')
        ]);
        
        return back()->with('success', 'Soal berhasil diperbarui!');
    }

    public function destroyQuestion($id)
    {
        $q = CbtQuestion::findOrFail($id);
        if($q->cbt_question_bank_id) {
            
            if ($q->question_image && Storage::exists('public/' . $q->question_image)) {
                Storage::delete('public/' . $q->question_image);
            }
            if ($q->audio_path && Storage::exists('public/' . $q->audio_path)) {
                Storage::delete('public/' . $q->audio_path);
            }
            
            $opts = is_string($q->options) ? json_decode($q->options, true) : ($q->options ?? []);
            foreach(['A', 'B', 'C', 'D', 'E'] as $opt) {
                if(isset($opts["image_$opt"]) && Storage::exists('public/' . $opts["image_$opt"])) {
                    Storage::delete('public/' . $opts["image_$opt"]);
                }
            }
            if(isset($opts['pairs'])) {
                foreach($opts['pairs'] as $pair) {
                    if(isset($pair['left_image']) && Storage::exists('public/' . $pair['left_image'])) {
                        Storage::delete('public/' . $pair['left_image']);
                    }
                    if(isset($pair['right_image']) && Storage::exists('public/' . $pair['right_image'])) {
                        Storage::delete('public/' . $pair['right_image']);
                    }
                }
            }

            $q->delete();
            return back()->with('success', 'Soal dihapus dari bank.');
        }
        return back()->with('error', 'Soal tidak valid.');
    }
    
    public function bulkDelete(Request $request, $bank_id)
    {
        if (!$request->question_ids) return back()->with('error', 'Tidak ada soal yang dipilih.');
        
        $ids = explode(',', $request->question_ids);
        $questions = CbtQuestion::whereIn('id', $ids)->get();

        foreach ($questions as $question) {
            if ($question->question_image && Storage::exists('public/' . $question->question_image)) {
                Storage::delete('public/' . $question->question_image);
            }
            
            $opts = is_string($question->options) ? json_decode($question->options, true) : ($question->options ?? []);
            foreach(['A', 'B', 'C', 'D', 'E'] as $opt) {
                if(isset($opts["image_$opt"]) && Storage::exists('public/' . $opts["image_$opt"])) {
                    Storage::delete('public/' . $opts["image_$opt"]);
                }
            }
            if(isset($opts['pairs'])) {
                foreach($opts['pairs'] as $pair) {
                    if(isset($pair['left_image']) && Storage::exists('public/' . $pair['left_image'])) Storage::delete('public/' . $pair['left_image']);
                    if(isset($pair['right_image']) && Storage::exists('public/' . $pair['right_image'])) Storage::delete('public/' . $pair['right_image']);
                }
            }
            
            $question->delete();
        }

        return back()->with('success', count($ids) . ' soal berhasil dihapus dari Bank Soal.');
    }

    public function bulkWeight(Request $request, $bank_id)
    {
        if (!$request->question_ids || !$request->score_weight) return back()->with('error', 'Data tidak lengkap.');
        
        $ids = explode(',', $request->question_ids);
        CbtQuestion::whereIn('id', $ids)->update(['score_weight' => $request->score_weight]);
        
        return back()->with('success', 'Bobot ' . count($ids) . ' soal di Bank Soal berhasil diubah.');
    }

    public function storeFromExam(Request $request, $exam_id)
    {
        $exam = CbtExam::with('questions')->findOrFail($exam_id);

        if ($exam->questions->count() == 0) {
            return back()->with('error', 'Tidak ada soal di ujian ini untuk disimpan.');
        }

        DB::beginTransaction();
        try {
            $targetBankId = null;
            if ($request->mode === 'new') {
                // <-- PERBAIKAN: Menambahkan validasi folder_id
                $request->validate([
                    'new_title' => 'required',
                    'folder_id' => 'required|exists:cbt_bank_folders,id' 
                ]);
                
                $newBank = CbtQuestionBank::create([
                    'cbt_bank_folder_id' => $request->folder_id, // <-- PERBAIKAN: Menambahkan Folder ID agar tidak "Yatim Piatu"
                    'code' => strtoupper(Str::random(6)),
                    'title' => $request->new_title,
                    'subject_name' => $exam->subject_name,
                    'class_level' => $exam->class_level,
                    'author_id' => Auth::id(),
                ]);
                $targetBankId = $newBank->id;
            } 
            else {
                $request->validate(['bank_id' => 'required']);
                $targetBankId = $request->bank_id;
            }

            $count = 0;
            foreach ($exam->questions as $q) {               
                $newQ = $q->replicate();
                $newQ->cbt_exam_id = null; 
                $newQ->cbt_question_bank_id = $targetBankId;                
                $newQ->save();
                $count++;
            }

            DB::commit();
            return back()->with('success', "Berhasil menyimpan $count soal ke Bank Soal.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

     public function importToExam(Request $request, $exam_id)
    {
        $request->validate([
            'bank_id' => 'required',
            'import_mode' => 'nullable|string',
            'selected_question_ids' => 'nullable|array'
        ]);
        
        $exam = CbtExam::findOrFail($exam_id);
        $bank = CbtQuestionBank::with('questions')->findOrFail($request->bank_id);

        if ($bank->questions->count() == 0) {
            return back()->with('error', 'Bank soal ini kosong.');
        }

        $questionsToImport = collect();
        if ($request->import_mode === 'partial' && !empty($request->selected_question_ids)) {
            $questionsToImport = $bank->questions->whereIn('id', $request->selected_question_ids);
        } else {
            $questionsToImport = $bank->questions;
        }

        if ($questionsToImport->count() == 0) {
            return back()->with('error', 'Tidak ada soal valid yang dipilih untuk diimpor.');
        }

        DB::beginTransaction();
        try {
            $count = 0;
            foreach ($questionsToImport as $q) {
                $newQ = $q->replicate();
                $newQ->cbt_question_bank_id = null;
                $newQ->cbt_exam_id = $exam->id;
                
                $newQ->save();
                $count++;
            }

            DB::commit();
            return back()->with('success', "Berhasil mengambil $count soal dari Bank.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengambil: ' . $e->getMessage());
        }
    }

     public function printQuestions($id)
    {
        $bank = CbtQuestionBank::with('questions')->findOrFail($id);
        $title = $bank->title;
        $subject = $bank->subject_name;
        $info = "Kelas: " . $bank->class_level . " | Kode Bank: " . $bank->code;
        $questions = $bank->questions;
        $type = 'Gudang Bank Soal';
        
        return view('cbt.print_questions', compact('title', 'subject', 'info', 'questions', 'type'));
    }

    public function importQuestions(Request $request, $id)
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx,csv'
        ]);

        try {
            // <-- PERBAIKAN: Menggunakan class QuestionsImport (sesuai namespace di atas)
            Excel::import(new QuestionsImport($id, true), $request->file('file'));
            return back()->with('success', 'Soal-soal dari Excel berhasil diimport ke Bank Soal!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengimport soal: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        return Excel::download(new QuestionTemplateExport, 'template_bank_soal.xlsx');
    }

    public function exportQuestions($id)
    {
        $bank = CbtQuestionBank::with('questions')->findOrFail($id);
        $questions = $bank->questions;

        $headers = ['soal', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'opsi_e', 'kunci', 'bobot', 'materi_kd'];

        $callback = function() use ($questions, $headers) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $headers);

            foreach ($questions as $q) {
                $opts = is_string($q->options) ? json_decode($q->options, true) : ($q->options ?? []);
                
                fputcsv($file, [
                    $q->question_text,
                    $q->option_A ?? ($opts['A'] ?? ''),
                    $q->option_B ?? ($opts['B'] ?? ''),
                    $q->option_C ?? ($opts['C'] ?? ''),
                    $q->option_D ?? ($opts['D'] ?? ''),
                    $q->option_E ?? ($opts['E'] ?? ''),
                    $q->correct_answer,
                    $q->score_weight,
                    $q->tags
                ]);
            }
            fclose($file);
        };

        $fileName = 'Export_Bank_' . Str::slug($bank->title) . '_' . date('Ymd_His') . '.csv';

        return response()->stream($callback, 200, [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ]);
    }    

    // =========================================================================
    // FITUR BARU: PREVIEW & EXPORT WORD
    // =========================================================================

    public function preview($id)
    {
        $bank = CbtQuestionBank::with('questions')->findOrFail($id);
        return view('cbt.bank.preview', compact('bank'));
    }

    public function exportWord($id)
    {
        $bank = CbtQuestionBank::with('questions')->findOrFail($id);
        $fileName = 'Bank_Soal_' . Str::slug($bank->title) . '_' . date('Ymd') . '.doc';

        $headers = [
            "Content-type" => "application/vnd.ms-word",
            "Content-Disposition" => "attachment;Filename={$fileName}",
            "Pragma" => "no-cache",
            "Expires" => "0"
        ];

        return response()->view('cbt.bank.export_word', compact('bank'))->withHeaders($headers);
    }
}