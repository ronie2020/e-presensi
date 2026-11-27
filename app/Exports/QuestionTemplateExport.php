<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class QuestionTemplateExport implements FromArray, WithHeadings, WithStyles, ShouldAutoSize
{
    public function headings(): array
    {
        // HEADER WAJIB (Sesuai QuestionsImport.php)
        return [
            'tipe',
            'soal',
            'opsi_a',
            'opsi_b',
            'opsi_c',
            'opsi_d',
            'opsi_e',
            'jawaban',
            'bobot',
            'poin_per_item',
            'materi_kd',
        ];
    }

    public function array(): array
    {
        // CONTOH DATA UNTUK SETIAP TIPE SOAL
        return [
            [
                'choice', // tipe
                'Siapakah Presiden pertama Indonesia?', // soal
                'Soeharto', // opsi_a
                'B.J. Habibie', // opsi_b
                'Ir. Soekarno', // opsi_c
                'Megawati', // opsi_d
                'Jokowi', // opsi_e
                'C', // jawaban (1 huruf)
                '2', // bobot
                '', // poin_per_item (kosongkan untuk PG biasa)
                'Sejarah', // materi_kd
            ],
            [
                'complex', // tipe (Pilihan Ganda Kompleks)
                'Manakah yang termasuk bilangan prima? (Pilih lebih dari satu)',
                '2',
                '4',
                '5',
                '7',
                '9',
                'A,C,D', // jawaban (pisahkan dengan koma)
                '9', // bobot (otomatis 3 kunci x 3 poin = 9)
                '3', // poin_per_item (poin per jawaban benar)
                'Matematika',
            ],
            [
                'true_false', // tipe (Benar / Salah Multi-Pernyataan)
                'Tentukan apakah pernyataan berikut Benar atau Salah:',
                'Matahari terbit dari arah timur.', // Pernyataan 1 (opsi_a)
                'Air mendidih pada suhu 50 derajat Celcius.', // Pernyataan 2 (opsi_b)
                'Indonesia merdeka pada tahun 1945.', // Pernyataan 3 (opsi_c)
                '', // Pernyataan 4 (opsional)
                '', // Pernyataan 5 (opsional)
                'Benar,Salah,Benar', // jawaban (pisahkan koma sesuai urutan pernyataan, bisa B/S atau Benar/Salah)
                '6', // bobot (otomatis 3 pernyataan x 2 poin = 6)
                '2', // poin_per_item (poin per pernyataan benar)
                'IPA & IPS',
            ],
            [
                'essay', // tipe
                'Jelaskan secara singkat pengertian ekosistem!',
                '',
                '',
                '',
                '',
                '',
                'Hubungan timbal balik antara makhluk hidup dan lingkungannya', // jawaban/kunci opsional
                '5',
                '',
                'Biologi',
            ],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Bikin Header jadi Bold biar cantik
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}