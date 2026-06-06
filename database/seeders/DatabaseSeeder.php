<?php

namespace Database\Seeders;

use App\Enums\ContentType;
use App\Models\Category;
use App\Models\Content;
use App\Models\LearningPath;
use App\Models\Plan;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Cetar',
            'email' => 'admin@cetar.test',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'User Demo',
            'email' => 'user@cetar.test',
            'password' => Hash::make('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        $planBulanan = Plan::create([
            'name' => 'Paket Bulanan',
            'type' => 'monthly',
            'price' => 99000,
            'is_active' => true,
            'description' => 'Akses penuh semua materi, quiz, dan try out selama 1 bulan.',
            'features' => ['Semua Materi Video', 'Quiz Tak Terbatas', 'Try Out Simulasi', 'Pembahasan Lengkap'],
            'trial_days' => 3,
            'order' => 1,
        ]);
        Plan::create([
            'name' => 'Paket Tahunan',
            'type' => 'yearly',
            'price' => 799000,
            'is_active' => true,
            'description' => 'Hemat 33%! Akses penuh selama 1 tahun penuh termasuk update materi terbaru.',
            'features' => ['Semua Materi Video', 'Quiz Tak Terbatas', 'Try Out Simulasi', 'Pembahasan Lengkap', 'Update Materi Gratis', 'Akses 1 Tahun'],
            'trial_days' => 7,
            'highlight_label' => 'Terbaik',
            'is_highlighted' => true,
            'order' => 2,
        ]);

        $cpns = Category::create([
            'name' => 'CPNS 2025',
            'slug' => 'cpns',
            'description' => 'Persiapan lengkap Seleksi Kompetensi Dasar CPNS 2025 mencakup TWK, TIU, dan TKP.',
            'icon' => 'academic-cap',
            'order' => 1,
            'is_published' => true,
            'plan_id' => $planBulanan->id,
        ]);
        Category::create(['parent_id' => $cpns->id, 'name' => 'TWK', 'slug' => 'cpns-twk']);
        Category::create(['parent_id' => $cpns->id, 'name' => 'TIU', 'slug' => 'cpns-tiu']);
        Category::create(['parent_id' => $cpns->id, 'name' => 'TKP', 'slug' => 'cpns-tkp']);

        // Sample contents (video materi)
        $materi1 = Content::create([
            'category_id' => $cpns->id,
            'title' => 'Pengantar CPNS 2025 — Sistem SKD & SKB',
            'type' => ContentType::VideoUrl,
            'source_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_free_trial' => true,
        ]);
        $materi2 = Content::create([
            'category_id' => $cpns->id,
            'title' => 'Teknik Menjawab Soal TWK dengan Cepat',
            'type' => ContentType::VideoUrl,
            'source_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_free_trial' => false,
        ]);
        $materi3 = Content::create([
            'category_id' => $cpns->id,
            'title' => 'Strategi TIU — Logika & Aritmetika',
            'type' => ContentType::VideoUrl,
            'source_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_free_trial' => false,
        ]);

        // Sample quizzes
        $quiz1 = Quiz::create([
            'category_id' => $cpns->id,
            'title' => 'Mini Quiz TWK — Pancasila & UUD 1945',
            'duration_minutes' => 20,
            'is_free_trial' => true,
        ]);
        $quiz2 = Quiz::create([
            'category_id' => $cpns->id,
            'title' => 'Mini Quiz TIU — Numerik & Analogi',
            'duration_minutes' => 20,
            'is_free_trial' => false,
        ]);
        $tryout1 = Quiz::create([
            'category_id' => $cpns->id,
            'title' => 'Try Out SKD Full — Simulasi CPNS 2025',
            'duration_minutes' => 100,
            'is_free_trial' => false,
        ]);

        // Learning roadmap steps for CPNS package
        LearningPath::create([
            'category_id' => $cpns->id, 'order' => 1,
            'title' => 'Pengantar CPNS 2025',
            'description' => 'Pelajari sistem dan alur seleksi CPNS 2025.',
            'type' => 'materi',
            'content_id' => $materi1->id,
            'is_free_trial' => true,
        ]);
        LearningPath::create([
            'category_id' => $cpns->id, 'order' => 2,
            'title' => 'Materi TWK — Pancasila & UUD',
            'description' => 'Kuasai materi Tes Wawasan Kebangsaan.',
            'type' => 'materi',
            'content_id' => $materi2->id,
            'is_free_trial' => false,
        ]);
        LearningPath::create([
            'category_id' => $cpns->id, 'order' => 3,
            'title' => 'Quiz TWK — Pancasila & UUD 1945',
            'description' => 'Uji pemahaman kamu tentang TWK.',
            'type' => 'quiz',
            'quiz_id' => $quiz1->id,
            'is_free_trial' => true,
        ]);
        LearningPath::create([
            'category_id' => $cpns->id, 'order' => 4,
            'title' => 'Materi TIU — Logika & Aritmetika',
            'description' => 'Strategi mengerjakan soal TIU dengan efisien.',
            'type' => 'materi',
            'content_id' => $materi3->id,
            'is_free_trial' => false,
        ]);
        LearningPath::create([
            'category_id' => $cpns->id, 'order' => 5,
            'title' => 'Quiz TIU — Numerik & Analogi',
            'description' => 'Latih kemampuan numerik dan analogi.',
            'type' => 'quiz',
            'quiz_id' => $quiz2->id,
            'is_free_trial' => false,
        ]);
        LearningPath::create([
            'category_id' => $cpns->id, 'order' => 6,
            'title' => 'Try Out SKD Full',
            'description' => 'Simulasi lengkap SKD CPNS 2025 (TWK + TIU + TKP).',
            'type' => 'tryout',
            'quiz_id' => $tryout1->id,
            'is_free_trial' => false,
        ]);
    }
}
