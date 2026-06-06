<?php

namespace App\Jobs;

use App\Imports\QuestionsImport;
use App\Models\User;
use App\Notifications\GeneralNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ImportQuestionsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 300;

    public int $tries = 3;

    public function __construct(
        private string $filePath,
        private int $quizId,
        private int $adminUserId,
    ) {}

    public function handle(): void
    {
        $import = new QuestionsImport($this->quizId);

        Excel::import($import, $this->filePath, 'local');

        Storage::disk('local')->delete($this->filePath);

        $inserted = $import->getInserted();
        $skipped = $import->getSkipped();
        $errors = array_slice($import->getErrors(), 0, 20);

        $admin = User::findOrFail($this->adminUserId);
        $admin->notify(new GeneralNotification([
            'title' => 'Import Soal Selesai',
            'message' => "Berhasil import {$inserted} soal. {$skipped} baris dilewati.",
            'inserted' => $inserted,
            'skipped' => $skipped,
            'errors' => $errors,
        ]));
    }

    public function failed(\Throwable $e): void
    {
        Storage::disk('local')->delete($this->filePath);

        $admin = User::find($this->adminUserId);
        $admin?->notify(new GeneralNotification([
            'title' => 'Import Soal Gagal',
            'message' => 'Terjadi kesalahan saat memproses file: '.$e->getMessage(),
        ]));
    }
}
