<?php

namespace App\Livewire\Admin;

use App\Jobs\ImportQuestionsJob;
use App\Models\Quiz;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Mary\Traits\Toast;

#[Layout('layouts.app')]
#[Title('Import Soal')]
class QuestionImporter extends Component
{
    use Toast, WithFileUploads;

    public mixed $file = null;

    public int $quizId = 0;

    public string $status = 'idle';

    protected function rules(): array
    {
        return [
            'file' => 'required|file|mimes:xlsx,xls,csv|max:20480',
            'quizId' => 'required|integer|exists:quizzes,id',
        ];
    }

    public function import(): void
    {
        $this->validate();

        $ext = $this->file->getClientOriginalExtension();
        $path = $this->file->storeAs(
            'imports',
            'questions-'.now()->timestamp.'-'.auth()->id().'.'.$ext,
            'local'
        );

        ImportQuestionsJob::dispatch($path, $this->quizId, auth()->id());

        $this->status = 'processing';
        $this->file = null;

        $this->success(
            'File diterima dan sedang diproses di background. '.
            'Anda akan mendapat notifikasi setelah selesai.'
        );
    }

    public function resetImport(): void
    {
        $this->status = 'idle';
        $this->file = null;
        $this->quizId = 0;
    }

    public function render(): View
    {
        $quizzes = Quiz::orderBy('title')->get(['id', 'title']);

        return view('livewire.admin.question-importer', [
            'quizzes' => $quizzes,
        ]);
    }
}
