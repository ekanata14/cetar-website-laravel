<?php

namespace App\Imports;

use App\Models\Question;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class QuestionsImport implements ToCollection, WithChunkReading, WithHeadingRow
{
    private int $inserted = 0;

    private int $skipped = 0;

    /** @var string[] */
    private array $errors = [];

    public function __construct(private readonly int $quizId) {}

    public function chunkSize(): int
    {
        return 200;
    }

    public function collection(Collection $rows): void
    {
        foreach ($rows as $rowNum => $row) {
            $correctOpt = strtolower(trim((string) ($row['correct_opt'] ?? '')));

            if ($correctOpt === '' || ! in_array($correctOpt, ['a', 'b', 'c', 'd', 'e'], true)) {
                $this->skipped++;
                $this->errors[] = "Baris {$rowNum}: correct_opt '{$row['correct_opt']}' tidak valid (harus A–E).";

                continue;
            }

            $questionText = trim((string) ($row['question_text'] ?? ''));

            if ($questionText === '') {
                $this->skipped++;
                $this->errors[] = "Baris {$rowNum}: question_text kosong.";

                continue;
            }

            $subTest = strtolower(trim((string) ($row['sub_test'] ?? '')));
            $subTest = in_array($subTest, ['twk', 'tiu', 'tkp'], true) ? $subTest : null;

            Question::create([
                'quiz_id' => $this->quizId,
                'sub_test' => $subTest,
                'question_text' => $questionText,
                'opt_a' => trim((string) ($row['opt_a'] ?? '')),
                'opt_b' => trim((string) ($row['opt_b'] ?? '')),
                'opt_c' => trim((string) ($row['opt_c'] ?? '')),
                'opt_d' => trim((string) ($row['opt_d'] ?? '')),
                'opt_e' => trim((string) ($row['opt_e'] ?? '')),
                'correct_opt' => $correctOpt,
                'short_explanation' => trim((string) ($row['short_explanation'] ?? '')) ?: null,
                'detail_explanation' => trim((string) ($row['detail_explanation'] ?? '')) ?: null,
            ]);

            $this->inserted++;
        }
    }

    public function getInserted(): int
    {
        return $this->inserted;
    }

    public function getSkipped(): int
    {
        return $this->skipped;
    }

    /** @return string[] */
    public function getErrors(): array
    {
        return $this->errors;
    }
}
