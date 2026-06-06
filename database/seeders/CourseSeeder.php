<?php

namespace Database\Seeders;

use App\Enums\ContentType;
use App\Models\Category;
use App\Models\Content;
use App\Models\LearningPath;
use App\Models\Plan;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $bulanan = Plan::where('type', 'monthly')->first();
        $tahunan = Plan::where('type', 'yearly')->first();

        $this->seedCpns($bulanan);
        $this->seedSnbt($tahunan);
    }

    // ─────────────────────────────────────────────────────────────────
    // CPNS 2025
    // ─────────────────────────────────────────────────────────────────

    private function seedCpns(Plan $plan): void
    {
        $cpns = Category::create([
            'name' => 'CPNS 2025',
            'slug' => 'cpns-2025',
            'description' => 'Persiapan lengkap Seleksi Kompetensi Dasar CPNS 2025 mencakup TWK, TIU, dan TKP.',
            'icon' => 'academic-cap',
            'order' => 1,
            'is_published' => true,
            'plan_id' => $plan->id,
            'estimated_hours' => 20,
        ]);

        $this->seedTwk($cpns);
        $this->seedTiu($cpns);
        $this->seedTkp($cpns);
    }

    private function seedTwk(Category $parent): void
    {
        $twk = Category::create([
            'parent_id' => $parent->id,
            'plan_id' => $parent->plan_id,
            'name' => 'TWK — Tes Wawasan Kebangsaan',
            'slug' => 'cpns-twk',
            'description' => 'Materi dan latihan soal Tes Wawasan Kebangsaan: Pancasila, UUD 1945, NKRI, dan Bhinneka Tunggal Ika.',
            'order' => 1,
            'is_published' => true,
            'estimated_hours' => 7,
        ]);

        $c1 = Content::create([
            'category_id' => $twk->id,
            'title' => 'Pengantar TWK — Pancasila & Sejarah Kemerdekaan',
            'type' => ContentType::VideoUrl,
            'source_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_free_trial' => true,
        ]);
        $c2 = Content::create([
            'category_id' => $twk->id,
            'title' => 'UUD 1945 & Amandemen — Pasal Penting',
            'type' => ContentType::VideoUrl,
            'source_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_free_trial' => false,
        ]);
        $c3 = Content::create([
            'category_id' => $twk->id,
            'title' => 'Modul Ringkas TWK — Wawasan Nusantara & NKRI',
            'type' => ContentType::Pdf,
            'source_url' => 'https://example.com/modul-twk.pdf',
            'is_free_trial' => false,
        ]);

        $quiz = Quiz::create([
            'category_id' => $twk->id,
            'title' => 'Latihan Soal TWK #1 — Pancasila & UUD',
            'duration_minutes' => 30,
            'is_free_trial' => true,
        ]);
        $this->makeQuestions($quiz, $this->twkQuizQuestions(), 'twk');

        $tryout = Quiz::create([
            'category_id' => $twk->id,
            'title' => 'Try Out TWK Full — Simulasi SKD',
            'duration_minutes' => 45,
            'is_free_trial' => false,
        ]);
        $this->makeQuestions($tryout, $this->twkTryoutQuestions(), 'twk');

        $this->makeRoadmap($twk, [
            ['title' => 'Pengantar TWK & Pancasila',         'type' => 'materi', 'content_id' => $c1->id,      'order' => 1, 'is_free_trial' => true,  'description' => 'Pahami dasar-dasar Pancasila dan sejarah kemerdekaan.'],
            ['title' => 'UUD 1945 — Pasal-Pasal Penting',    'type' => 'materi', 'content_id' => $c2->id,      'order' => 2, 'is_free_trial' => false, 'description' => 'Kuasai pasal-pasal kunci UUD 1945 yang sering muncul di ujian.'],
            ['title' => 'Modul Wawasan Nusantara & NKRI',    'type' => 'materi', 'content_id' => $c3->id,      'order' => 3, 'is_free_trial' => false, 'description' => 'Baca modul ringkas untuk memperkuat pemahaman konsep.'],
            ['title' => 'Latihan Soal TWK #1',               'type' => 'quiz',   'quiz_id' => $quiz->id,    'order' => 4, 'is_free_trial' => true,  'description' => 'Uji pemahaman kamu tentang Pancasila dan UUD 1945.'],
            ['title' => 'Try Out TWK Full',                  'type' => 'tryout', 'quiz_id' => $tryout->id,  'order' => 5, 'is_free_trial' => false, 'description' => 'Simulasi lengkap TWK seperti kondisi ujian sesungguhnya.'],
        ]);
    }

    private function seedTiu(Category $parent): void
    {
        $tiu = Category::create([
            'parent_id' => $parent->id,
            'plan_id' => $parent->plan_id,
            'name' => 'TIU — Tes Intelejensi Umum',
            'slug' => 'cpns-tiu',
            'description' => 'Latihan soal TIU: deret angka, analogi verbal, silogisme, dan aritmetika dasar.',
            'order' => 2,
            'is_published' => true,
            'estimated_hours' => 7,
        ]);

        $c1 = Content::create([
            'category_id' => $tiu->id,
            'title' => 'Teknik Cepat Deret Angka & Pola',
            'type' => ContentType::VideoUrl,
            'source_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_free_trial' => false,
        ]);
        $c2 = Content::create([
            'category_id' => $tiu->id,
            'title' => 'Analogi Verbal & Silogisme — Strategi Menjawab',
            'type' => ContentType::VideoUrl,
            'source_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_free_trial' => false,
        ]);
        $c3 = Content::create([
            'category_id' => $tiu->id,
            'title' => 'Modul Ringkas TIU — Aritmetika & Logika',
            'type' => ContentType::Pdf,
            'source_url' => 'https://example.com/modul-tiu.pdf',
            'is_free_trial' => false,
        ]);

        $quiz = Quiz::create([
            'category_id' => $tiu->id,
            'title' => 'Latihan Soal TIU #1 — Deret & Analogi',
            'duration_minutes' => 30,
            'is_free_trial' => false,
        ]);
        $this->makeQuestions($quiz, $this->tiuQuizQuestions(), 'tiu');

        $tryout = Quiz::create([
            'category_id' => $tiu->id,
            'title' => 'Try Out TIU Full — Simulasi SKD',
            'duration_minutes' => 45,
            'is_free_trial' => false,
        ]);
        $this->makeQuestions($tryout, $this->tiuTryoutQuestions(), 'tiu');

        $this->makeRoadmap($tiu, [
            ['title' => 'Teknik Deret Angka & Pola',         'type' => 'materi', 'content_id' => $c1->id,     'order' => 1, 'is_free_trial' => false, 'description' => 'Pelajari pola-pola umum deret angka yang sering diujikan.'],
            ['title' => 'Analogi Verbal & Silogisme',        'type' => 'materi', 'content_id' => $c2->id,     'order' => 2, 'is_free_trial' => false, 'description' => 'Strategi menjawab soal analogi dan penarikan kesimpulan.'],
            ['title' => 'Modul Aritmetika & Logika',         'type' => 'materi', 'content_id' => $c3->id,     'order' => 3, 'is_free_trial' => false, 'description' => 'Rangkuman rumus dan teknik aritmetika dasar.'],
            ['title' => 'Latihan Soal TIU #1',               'type' => 'quiz',   'quiz_id' => $quiz->id,   'order' => 4, 'is_free_trial' => false, 'description' => 'Kerjakan latihan deret angka dan analogi verbal.'],
            ['title' => 'Try Out TIU Full',                  'type' => 'tryout', 'quiz_id' => $tryout->id, 'order' => 5, 'is_free_trial' => false, 'description' => 'Simulasi penuh TIU dalam waktu ujian sesungguhnya.'],
        ]);
    }

    private function seedTkp(Category $parent): void
    {
        $tkp = Category::create([
            'parent_id' => $parent->id,
            'plan_id' => $parent->plan_id,
            'name' => 'TKP — Tes Karakteristik Pribadi',
            'slug' => 'cpns-tkp',
            'description' => 'Latihan soal TKP: integritas, pelayanan publik, dan kerja sama tim.',
            'order' => 3,
            'is_published' => true,
            'estimated_hours' => 6,
        ]);

        $c1 = Content::create([
            'category_id' => $tkp->id,
            'title' => 'Memahami Karakteristik ASN Ideal',
            'type' => ContentType::VideoUrl,
            'source_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_free_trial' => false,
        ]);
        $c2 = Content::create([
            'category_id' => $tkp->id,
            'title' => 'Strategi Menjawab Soal TKP dengan Tepat',
            'type' => ContentType::VideoUrl,
            'source_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_free_trial' => false,
        ]);

        $quiz = Quiz::create([
            'category_id' => $tkp->id,
            'title' => 'Latihan Soal TKP — Integritas & Pelayanan',
            'duration_minutes' => 30,
            'is_free_trial' => false,
        ]);
        $this->makeQuestions($quiz, $this->tkpQuizQuestions(), 'tkp');

        $this->makeRoadmap($tkp, [
            ['title' => 'Karakteristik ASN Ideal',           'type' => 'materi', 'content_id' => $c1->id,   'order' => 1, 'is_free_trial' => false, 'description' => 'Pelajari nilai-nilai dasar ASN yang diuji dalam TKP.'],
            ['title' => 'Strategi Menjawab TKP',             'type' => 'materi', 'content_id' => $c2->id,   'order' => 2, 'is_free_trial' => false, 'description' => 'Pahami pola penilaian dan cara memilih jawaban terbaik.'],
            ['title' => 'Latihan Soal TKP',                  'type' => 'quiz',   'quiz_id' => $quiz->id, 'order' => 3, 'is_free_trial' => false, 'description' => 'Kerjakan soal-soal TKP dan lihat penjelasannya.'],
        ]);
    }

    // ─────────────────────────────────────────────────────────────────
    // SNBT 2025
    // ─────────────────────────────────────────────────────────────────

    private function seedSnbt(Plan $plan): void
    {
        $snbt = Category::create([
            'name' => 'SNBT 2025',
            'slug' => 'snbt-2025',
            'description' => 'Persiapan lengkap Seleksi Nasional Berdasarkan Tes 2025 mencakup Matematika, Bahasa Indonesia, dan Penalaran Umum.',
            'icon' => 'book-open',
            'order' => 2,
            'is_published' => true,
            'plan_id' => $plan->id,
            'estimated_hours' => 18,
        ]);

        $this->seedMatematika($snbt);
        $this->seedBahasaIndonesia($snbt);
        $this->seedPenalaranUmum($snbt);
    }

    private function seedMatematika(Category $parent): void
    {
        $mat = Category::create([
            'parent_id' => $parent->id,
            'plan_id' => $parent->plan_id,
            'name' => 'Matematika Dasar',
            'slug' => 'snbt-matematika',
            'description' => 'Latihan soal matematika dasar SNBT: aljabar, geometri, dan bilangan.',
            'order' => 1,
            'is_published' => true,
            'estimated_hours' => 6,
        ]);

        $c1 = Content::create([
            'category_id' => $mat->id,
            'title' => 'Aljabar & Persamaan Linear — Teknik Cepat',
            'type' => ContentType::VideoUrl,
            'source_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_free_trial' => true,
        ]);
        $c2 = Content::create([
            'category_id' => $mat->id,
            'title' => 'Geometri & Keliling — Rumus Praktis',
            'type' => ContentType::VideoUrl,
            'source_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_free_trial' => false,
        ]);

        $quiz = Quiz::create([
            'category_id' => $mat->id,
            'title' => 'Latihan Matematika Dasar SNBT',
            'duration_minutes' => 30,
            'is_free_trial' => false,
        ]);
        $this->makeQuestions($quiz, $this->matematikaQuestions());

        $this->makeRoadmap($mat, [
            ['title' => 'Aljabar & Persamaan Linear',        'type' => 'materi', 'content_id' => $c1->id,   'order' => 1, 'is_free_trial' => true,  'description' => 'Kuasai teknik cepat menyelesaikan soal aljabar.'],
            ['title' => 'Geometri & Keliling Bangun Datar',  'type' => 'materi', 'content_id' => $c2->id,   'order' => 2, 'is_free_trial' => false, 'description' => 'Pelajari rumus-rumus geometri yang sering diujikan.'],
            ['title' => 'Latihan Matematika Dasar',          'type' => 'quiz',   'quiz_id' => $quiz->id, 'order' => 3, 'is_free_trial' => false, 'description' => 'Kerjakan soal-soal latihan matematika SNBT.'],
        ]);
    }

    private function seedBahasaIndonesia(Category $parent): void
    {
        $bi = Category::create([
            'parent_id' => $parent->id,
            'plan_id' => $parent->plan_id,
            'name' => 'Bahasa Indonesia',
            'slug' => 'snbt-bahasa-indonesia',
            'description' => 'Latihan soal Bahasa Indonesia SNBT: pemahaman bacaan, kosakata, dan tata bahasa.',
            'order' => 2,
            'is_published' => true,
            'estimated_hours' => 6,
        ]);

        $c1 = Content::create([
            'category_id' => $bi->id,
            'title' => 'Pemahaman Bacaan & Menemukan Kalimat Utama',
            'type' => ContentType::VideoUrl,
            'source_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_free_trial' => false,
        ]);
        $c2 = Content::create([
            'category_id' => $bi->id,
            'title' => 'Sinonim, Antonim & Ejaan yang Disempurnakan',
            'type' => ContentType::VideoUrl,
            'source_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_free_trial' => false,
        ]);

        $quiz = Quiz::create([
            'category_id' => $bi->id,
            'title' => 'Latihan Bahasa Indonesia SNBT',
            'duration_minutes' => 30,
            'is_free_trial' => false,
        ]);
        $this->makeQuestions($quiz, $this->bahasaIndonesiaQuestions());

        $this->makeRoadmap($bi, [
            ['title' => 'Pemahaman Bacaan',                  'type' => 'materi', 'content_id' => $c1->id,   'order' => 1, 'is_free_trial' => false, 'description' => 'Strategi menemukan ide pokok dan kalimat utama paragraf.'],
            ['title' => 'Kosakata & Ejaan Baku',             'type' => 'materi', 'content_id' => $c2->id,   'order' => 2, 'is_free_trial' => false, 'description' => 'Pelajari sinonim, antonim, dan aturan EYD.'],
            ['title' => 'Latihan Bahasa Indonesia',          'type' => 'quiz',   'quiz_id' => $quiz->id, 'order' => 3, 'is_free_trial' => false, 'description' => 'Uji kemampuan Bahasa Indonesia kamu.'],
        ]);
    }

    private function seedPenalaranUmum(Category $parent): void
    {
        $pu = Category::create([
            'parent_id' => $parent->id,
            'plan_id' => $parent->plan_id,
            'name' => 'Penalaran Umum',
            'slug' => 'snbt-penalaran-umum',
            'description' => 'Latihan soal penalaran umum SNBT: silogisme, deduksi, dan analisis argumen.',
            'order' => 3,
            'is_published' => true,
            'estimated_hours' => 6,
        ]);

        $c1 = Content::create([
            'category_id' => $pu->id,
            'title' => 'Silogisme & Penalaran Deduktif — Cara Cepat',
            'type' => ContentType::VideoUrl,
            'source_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_free_trial' => false,
        ]);
        $c2 = Content::create([
            'category_id' => $pu->id,
            'title' => 'Analisis Argumen & Pernyataan Setara',
            'type' => ContentType::VideoUrl,
            'source_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_free_trial' => false,
        ]);

        $quiz = Quiz::create([
            'category_id' => $pu->id,
            'title' => 'Latihan Penalaran Umum SNBT',
            'duration_minutes' => 30,
            'is_free_trial' => false,
        ]);
        $this->makeQuestions($quiz, $this->penalaranUmumQuestions());

        $this->makeRoadmap($pu, [
            ['title' => 'Silogisme & Penalaran Deduktif',    'type' => 'materi', 'content_id' => $c1->id,   'order' => 1, 'is_free_trial' => false, 'description' => 'Pelajari cara menarik kesimpulan dari premis-premis.'],
            ['title' => 'Analisis Argumen',                  'type' => 'materi', 'content_id' => $c2->id,   'order' => 2, 'is_free_trial' => false, 'description' => 'Latihan analisis pernyataan setara dan kontraposisi.'],
            ['title' => 'Latihan Penalaran Umum',            'type' => 'quiz',   'quiz_id' => $quiz->id, 'order' => 3, 'is_free_trial' => false, 'description' => 'Kerjakan soal-soal penalaran logis.'],
        ]);
    }

    // ─────────────────────────────────────────────────────────────────
    // Helpers
    // ─────────────────────────────────────────────────────────────────

    private function makeRoadmap(Category $cat, array $steps): void
    {
        foreach ($steps as $step) {
            LearningPath::create(array_merge(['category_id' => $cat->id], $step));
        }
    }

    private function makeQuestions(Quiz $quiz, array $questions, ?string $subTest = null): void
    {
        $now = now()->toDateTimeString();
        $rows = array_map(fn (array $q) => array_merge($q, [
            'quiz_id' => $quiz->id,
            'sub_test' => $subTest,
            'created_at' => $now,
            'updated_at' => $now,
        ]), $questions);

        Question::insert($rows);
    }

    // ─────────────────────────────────────────────────────────────────
    // Question banks
    // ─────────────────────────────────────────────────────────────────

    private function twkQuizQuestions(): array
    {
        return [
            [
                'question_text' => 'Sila ke berapa dalam Pancasila yang berbunyi "Kemanusiaan yang Adil dan Beradab"?',
                'opt_a' => 'Pertama',
                'opt_b' => 'Kedua',
                'opt_c' => 'Ketiga',
                'opt_d' => 'Keempat',
                'opt_e' => 'Kelima',
                'correct_opt' => 'b',
                'short_explanation' => 'Sila kedua Pancasila berbunyi "Kemanusiaan yang Adil dan Beradab".',
            ],
            [
                'question_text' => 'Berapa jumlah pasal dalam UUD 1945 (setelah amandemen)?',
                'opt_a' => '37 pasal',
                'opt_b' => '43 pasal',
                'opt_c' => '50 pasal',
                'opt_d' => '72 pasal',
                'opt_e' => '73 pasal',
                'correct_opt' => 'a',
                'short_explanation' => 'UUD 1945 memiliki 37 pasal, baik sebelum maupun setelah amandemen.',
            ],
            [
                'question_text' => 'Hari Kemerdekaan Indonesia diperingati setiap tanggal...',
                'opt_a' => '1 Juni',
                'opt_b' => '17 Agustus',
                'opt_c' => '28 Oktober',
                'opt_d' => '20 Mei',
                'opt_e' => '2 Mei',
                'correct_opt' => 'b',
                'short_explanation' => 'Indonesia merdeka pada 17 Agustus 1945, yang setiap tahun diperingati sebagai Hari Kemerdekaan.',
            ],
            [
                'question_text' => 'Lembaga negara yang berwenang membuat undang-undang bersama Presiden adalah...',
                'opt_a' => 'Mahkamah Agung',
                'opt_b' => 'Mahkamah Konstitusi',
                'opt_c' => 'Dewan Perwakilan Rakyat (DPR)',
                'opt_d' => 'Dewan Pertimbangan Agung',
                'opt_e' => 'Badan Pemeriksa Keuangan',
                'correct_opt' => 'c',
                'short_explanation' => 'Berdasarkan UUD 1945 Pasal 20, DPR memegang kekuasaan membentuk undang-undang.',
            ],
            [
                'question_text' => 'Tujuan nasional Indonesia dalam Pembukaan UUD 1945 alinea keempat adalah...',
                'opt_a' => 'Hanya melindungi segenap bangsa Indonesia',
                'opt_b' => 'Hanya memajukan kesejahteraan umum',
                'opt_c' => 'Hanya mencerdaskan kehidupan bangsa',
                'opt_d' => 'Hanya ikut melaksanakan ketertiban dunia',
                'opt_e' => 'Melindungi bangsa, memajukan kesejahteraan, mencerdaskan bangsa, dan ketertiban dunia',
                'correct_opt' => 'e',
                'short_explanation' => 'Alinea keempat Pembukaan UUD 1945 mencantumkan empat tujuan nasional sekaligus.',
            ],
        ];
    }

    private function twkTryoutQuestions(): array
    {
        return [
            [
                'question_text' => 'Motto "Bhinneka Tunggal Ika" berasal dari...',
                'opt_a' => 'Kitab Negarakertagama',
                'opt_b' => 'Kitab Sutasoma',
                'opt_c' => 'Kitab Mahabharata',
                'opt_d' => 'Kitab Ramayana',
                'opt_e' => 'Kitab Arjunawiwaha',
                'correct_opt' => 'b',
                'short_explanation' => '"Bhinneka Tunggal Ika" adalah kutipan dari Kitab Sutasoma karya Empu Tantular.',
            ],
            [
                'question_text' => 'Sistem pemerintahan Indonesia adalah...',
                'opt_a' => 'Parlementer',
                'opt_b' => 'Monarki konstitusional',
                'opt_c' => 'Presidensial',
                'opt_d' => 'Semi-presidensial',
                'opt_e' => 'Oligarki',
                'correct_opt' => 'c',
                'short_explanation' => 'Indonesia menganut sistem presidensial di mana presiden adalah kepala negara sekaligus kepala pemerintahan.',
            ],
            [
                'question_text' => 'Lembaga yang berwenang menguji undang-undang terhadap UUD 1945 adalah...',
                'opt_a' => 'Mahkamah Agung',
                'opt_b' => 'Dewan Perwakilan Rakyat',
                'opt_c' => 'Majelis Permusyawaratan Rakyat',
                'opt_d' => 'Mahkamah Konstitusi',
                'opt_e' => 'Presiden',
                'correct_opt' => 'd',
                'short_explanation' => 'Sesuai UUD 1945 Pasal 24C, Mahkamah Konstitusi berwenang menguji undang-undang terhadap UUD.',
            ],
            [
                'question_text' => 'UUD 1945 pertama kali disahkan oleh...',
                'opt_a' => 'Majelis Permusyawaratan Rakyat',
                'opt_b' => 'Dewan Perwakilan Rakyat',
                'opt_c' => 'Panitia Persiapan Kemerdekaan Indonesia (PPKI)',
                'opt_d' => 'Badan Penyelidik Usaha Persiapan Kemerdekaan Indonesia',
                'opt_e' => 'Presiden Soekarno',
                'correct_opt' => 'c',
                'short_explanation' => 'UUD 1945 disahkan oleh PPKI pada 18 Agustus 1945, sehari setelah Proklamasi Kemerdekaan.',
            ],
            [
                'question_text' => '"Persatuan Indonesia" merupakan sila ke berapa dalam Pancasila?',
                'opt_a' => 'Pertama',
                'opt_b' => 'Kedua',
                'opt_c' => 'Ketiga',
                'opt_d' => 'Keempat',
                'opt_e' => 'Kelima',
                'correct_opt' => 'c',
                'short_explanation' => 'Sila ketiga Pancasila berbunyi "Persatuan Indonesia".',
            ],
            [
                'question_text' => 'Konsep "Wawasan Nusantara" menegaskan bahwa Indonesia adalah...',
                'opt_a' => 'Negara kepulauan yang wilayahnya terpisah-pisah',
                'opt_b' => 'Satu kesatuan wilayah darat, laut, dan udara',
                'opt_c' => 'Negara yang hanya terdiri dari pulau-pulau besar',
                'opt_d' => 'Wilayah yang dibagi berdasarkan suku bangsa',
                'opt_e' => 'Federasi pulau-pulau yang berdiri sendiri',
                'correct_opt' => 'b',
                'short_explanation' => 'Wawasan Nusantara memandang Indonesia sebagai satu kesatuan utuh mencakup darat, laut, dan udara.',
            ],
            [
                'question_text' => 'Hak warga negara untuk mendapatkan pendidikan diatur dalam UUD 1945 pasal...',
                'opt_a' => 'Pasal 27',
                'opt_b' => 'Pasal 28',
                'opt_c' => 'Pasal 29',
                'opt_d' => 'Pasal 31',
                'opt_e' => 'Pasal 33',
                'correct_opt' => 'd',
                'short_explanation' => 'Hak atas pendidikan diatur dalam UUD 1945 Pasal 31 ayat (1).',
            ],
            [
                'question_text' => 'Ideologi resmi negara Indonesia adalah...',
                'opt_a' => 'Liberalisme',
                'opt_b' => 'Sosialisme',
                'opt_c' => 'Komunisme',
                'opt_d' => 'Pancasila',
                'opt_e' => 'Demokrasi liberal',
                'correct_opt' => 'd',
                'short_explanation' => 'Pancasila adalah dasar negara sekaligus ideologi resmi Negara Kesatuan Republik Indonesia.',
            ],
            [
                'question_text' => 'Lambang negara Indonesia adalah...',
                'opt_a' => 'Pohon Beringin',
                'opt_b' => 'Banteng',
                'opt_c' => 'Burung Garuda',
                'opt_d' => 'Bintang',
                'opt_e' => 'Padi dan Kapas',
                'correct_opt' => 'c',
                'short_explanation' => 'Burung Garuda Pancasila adalah lambang negara Indonesia yang ditetapkan dengan PP No. 66 Tahun 1951.',
            ],
            [
                'question_text' => 'Yang BUKAN merupakan ciri negara hukum (rechtsstaat) adalah...',
                'opt_a' => 'Supremasi hukum',
                'opt_b' => 'Persamaan di hadapan hukum',
                'opt_c' => 'Jaminan hak asasi manusia',
                'opt_d' => 'Kekuasaan penguasa yang absolut',
                'opt_e' => 'Peradilan yang bebas dan tidak memihak',
                'correct_opt' => 'd',
                'short_explanation' => 'Dalam negara hukum, tidak ada satu pun pihak yang memiliki kekuasaan absolut; semua tunduk pada hukum.',
            ],
        ];
    }

    private function tiuQuizQuestions(): array
    {
        return [
            [
                'question_text' => 'Deret: 2, 4, 8, 16, ... Angka selanjutnya adalah...',
                'opt_a' => '24',
                'opt_b' => '28',
                'opt_c' => '30',
                'opt_d' => '32',
                'opt_e' => '36',
                'correct_opt' => 'd',
                'short_explanation' => 'Pola ×2: 2×2=4, 4×2=8, 8×2=16, 16×2=32.',
            ],
            [
                'question_text' => 'Analogi: BUKU : PERPUSTAKAAN = LUKISAN : ...',
                'opt_a' => 'Kantor',
                'opt_b' => 'Sekolah',
                'opt_c' => 'Museum',
                'opt_d' => 'Pameran',
                'opt_e' => 'Toko',
                'correct_opt' => 'c',
                'short_explanation' => 'Buku disimpan di perpustakaan; lukisan disimpan di museum.',
            ],
            [
                'question_text' => 'Premis: Semua burung bisa terbang. Penguin adalah burung. Kesimpulannya...',
                'opt_a' => 'Penguin tidak bisa terbang',
                'opt_b' => 'Penguin bisa terbang',
                'opt_c' => 'Tidak dapat disimpulkan',
                'opt_d' => 'Penguin bukan burung',
                'opt_e' => 'Burung bisa berenang',
                'correct_opt' => 'b',
                'short_explanation' => 'Menurut premis-premis yang diberikan, secara deduktif penguin bisa terbang (meski bertentangan dengan fakta).',
            ],
            [
                'question_text' => '15% dari 200 adalah...',
                'opt_a' => '25',
                'opt_b' => '28',
                'opt_c' => '30',
                'opt_d' => '32',
                'opt_e' => '35',
                'correct_opt' => 'c',
                'short_explanation' => '15/100 × 200 = 30.',
            ],
            [
                'question_text' => 'Kata yang berlawanan arti (antonim) dengan OPTIMIS adalah...',
                'opt_a' => 'Percaya diri',
                'opt_b' => 'Semangat',
                'opt_c' => 'Pesimis',
                'opt_d' => 'Gembira',
                'opt_e' => 'Berani',
                'correct_opt' => 'c',
                'short_explanation' => 'Antonim dari "optimis" (berpandangan positif) adalah "pesimis" (berpandangan negatif).',
            ],
        ];
    }

    private function tiuTryoutQuestions(): array
    {
        return [
            [
                'question_text' => 'Deret: 1, 3, 6, 10, 15, ... Angka selanjutnya adalah...',
                'opt_a' => '18',
                'opt_b' => '20',
                'opt_c' => '21',
                'opt_d' => '24',
                'opt_e' => '25',
                'correct_opt' => 'c',
                'short_explanation' => 'Bilangan segitiga: +2, +3, +4, +5, +6. Maka 15+6=21.',
            ],
            [
                'question_text' => 'KUAT : LEMAH = TINGGI : ...',
                'opt_a' => 'Rendah',
                'opt_b' => 'Jauh',
                'opt_c' => 'Besar',
                'opt_d' => 'Dekat',
                'opt_e' => 'Lebar',
                'correct_opt' => 'a',
                'short_explanation' => 'Hubungan antonim: kuat×lemah, tinggi×rendah.',
            ],
            [
                'question_text' => 'Sebuah persegi panjang memiliki panjang 12 cm dan lebar 8 cm. Luasnya adalah...',
                'opt_a' => '80 cm²',
                'opt_b' => '88 cm²',
                'opt_c' => '96 cm²',
                'opt_d' => '100 cm²',
                'opt_e' => '112 cm²',
                'correct_opt' => 'c',
                'short_explanation' => 'Luas = panjang × lebar = 12 × 8 = 96 cm².',
            ],
            [
                'question_text' => 'Silogisme: Semua mahasiswa rajin belajar. Budi adalah mahasiswa. Kesimpulannya...',
                'opt_a' => 'Budi mungkin rajin belajar',
                'opt_b' => 'Budi pasti rajin belajar',
                'opt_c' => 'Budi tidak rajin belajar',
                'opt_d' => 'Tidak dapat disimpulkan',
                'opt_e' => 'Budi kadang-kadang belajar',
                'correct_opt' => 'b',
                'short_explanation' => 'Dari dua premis universal yang valid, kesimpulan deduktifnya adalah Budi pasti rajin belajar.',
            ],
            [
                'question_text' => 'Sinonim dari kata GIGIH adalah...',
                'opt_a' => 'Malas',
                'opt_b' => 'Tekun',
                'opt_c' => 'Lambat',
                'opt_d' => 'Lemah',
                'opt_e' => 'Pasrah',
                'correct_opt' => 'b',
                'short_explanation' => 'Gigih dan tekun sama-sama berarti rajin dan sungguh-sungguh dalam mengerjakan sesuatu.',
            ],
            [
                'question_text' => '1/4 + 3/8 = ...',
                'opt_a' => '4/12',
                'opt_b' => '4/8',
                'opt_c' => '5/8',
                'opt_d' => '6/8',
                'opt_e' => '7/8',
                'correct_opt' => 'c',
                'short_explanation' => '1/4 = 2/8; 2/8 + 3/8 = 5/8.',
            ],
            [
                'question_text' => 'Deret huruf: A, C, E, G, ... Huruf selanjutnya adalah...',
                'opt_a' => 'H',
                'opt_b' => 'I',
                'opt_c' => 'J',
                'opt_d' => 'K',
                'opt_e' => 'L',
                'correct_opt' => 'b',
                'short_explanation' => 'Pola: lompat satu huruf (A, C, E, G, I).',
            ],
            [
                'question_text' => 'Analogi: DOKTER : PASIEN = GURU : ...',
                'opt_a' => 'Sekolah',
                'opt_b' => 'Buku',
                'opt_c' => 'Murid',
                'opt_d' => 'Pelajaran',
                'opt_e' => 'Kelas',
                'correct_opt' => 'c',
                'short_explanation' => 'Dokter melayani pasien; guru mendidik murid.',
            ],
            [
                'question_text' => 'Bilangan prima di antara 10 dan 20 berjumlah...',
                'opt_a' => '2 bilangan',
                'opt_b' => '3 bilangan',
                'opt_c' => '4 bilangan',
                'opt_d' => '5 bilangan',
                'opt_e' => '6 bilangan',
                'correct_opt' => 'c',
                'short_explanation' => 'Bilangan prima antara 10 dan 20: 11, 13, 17, 19 — ada 4 bilangan.',
            ],
            [
                'question_text' => 'Jika 3x + 5 = 20, maka nilai x adalah...',
                'opt_a' => '3',
                'opt_b' => '4',
                'opt_c' => '5',
                'opt_d' => '6',
                'opt_e' => '7',
                'correct_opt' => 'c',
                'short_explanation' => '3x = 20 - 5 = 15; x = 15/3 = 5.',
            ],
        ];
    }

    private function tkpQuizQuestions(): array
    {
        return [
            [
                'question_text' => 'Anda sebagai ASN mengetahui rekan kerja melakukan penyimpangan anggaran. Sikap terbaik Anda adalah...',
                'opt_a' => 'Segera melaporkan kepada atasan atau aparat berwenang sesuai prosedur',
                'opt_b' => 'Diam saja karena takut urusan panjang',
                'opt_c' => 'Ikut serta agar tidak dikucilkan',
                'opt_d' => 'Menceritakan kepada rekan kerja lain',
                'opt_e' => 'Pura-pura tidak tahu',
                'correct_opt' => 'a',
                'short_explanation' => 'Integritas ASN mengharuskan pelaporan penyimpangan melalui jalur yang benar demi kepentingan publik.',
            ],
            [
                'question_text' => 'Atasan Anda memberi tugas mendadak padahal Anda sudah punya jadwal penuh. Sikap paling tepat adalah...',
                'opt_a' => 'Mengkomunikasikan prioritas pekerjaan dan mencari solusi terbaik bersama atasan',
                'opt_b' => 'Langsung menolak karena sudah ada jadwal',
                'opt_c' => 'Menerima tanpa bicara apapun lalu mengerjakannya semampunya',
                'opt_d' => 'Mengabaikan tugas lama',
                'opt_e' => 'Mengeluh kepada rekan kerja',
                'correct_opt' => 'a',
                'short_explanation' => 'Komunikasi profesional dan pengelolaan prioritas adalah kunci kerja efektif seorang ASN.',
            ],
            [
                'question_text' => 'Seorang pelanggan datang dengan keluhan dan nada bicara yang kurang sopan. Sebagai petugas, Anda...',
                'opt_a' => 'Tetap profesional, sabar, dan melayani dengan penuh empati',
                'opt_b' => 'Membalas dengan nada yang sama agar ia sadar',
                'opt_c' => 'Meminta pelanggan pergi dan datang kembali setelah tenang',
                'opt_d' => 'Memanggil petugas keamanan',
                'opt_e' => 'Mendiamkan pelanggan hingga ia sendiri yang berbicara',
                'correct_opt' => 'a',
                'short_explanation' => 'Pelayanan prima menuntut profesionalisme dan empati, terlepas dari sikap pelanggan.',
            ],
            [
                'question_text' => 'Anda tidak setuju dengan keputusan yang baru saja diambil dalam rapat. Yang sebaiknya Anda lakukan adalah...',
                'opt_a' => 'Menyampaikan pendapat secara konstruktif dalam rapat atau melalui jalur resmi',
                'opt_b' => 'Keluar dari rapat sebagai bentuk protes',
                'opt_c' => 'Menolak melaksanakan keputusan tersebut',
                'opt_d' => 'Menghasut rekan lain untuk menolak keputusan',
                'opt_e' => 'Menyebarkan isu negatif di luar forum',
                'correct_opt' => 'a',
                'short_explanation' => 'ASN yang baik menyampaikan ketidaksetujuan melalui saluran yang tepat, bukan dengan cara yang merusak.',
            ],
            [
                'question_text' => 'Untuk meningkatkan kinerja secara berkelanjutan, yang paling tepat dilakukan seorang ASN adalah...',
                'opt_a' => 'Aktif mengembangkan kompetensi, mengikuti pelatihan, dan belajar dari pengalaman',
                'opt_b' => 'Menunggu perintah atasan sebelum mengambil inisiatif apapun',
                'opt_c' => 'Bekerja sesuka hati selama target angka terpenuhi',
                'opt_d' => 'Mengikuti apa yang dilakukan mayoritas rekan kerja',
                'opt_e' => 'Hanya mengandalkan pengalaman kerja yang sudah ada',
                'correct_opt' => 'a',
                'short_explanation' => 'ASN profesional bersikap proaktif dalam mengembangkan diri demi peningkatan layanan publik.',
            ],
        ];
    }

    private function matematikaQuestions(): array
    {
        return [
            [
                'question_text' => 'Nilai dari 3² + 4² adalah...',
                'opt_a' => '16',
                'opt_b' => '25',
                'opt_c' => '36',
                'opt_d' => '49',
                'opt_e' => '50',
                'correct_opt' => 'b',
                'short_explanation' => '3² = 9, 4² = 16; 9 + 16 = 25.',
            ],
            [
                'question_text' => 'Jika x = 3 dan y = 4, maka 2x + 3y = ...',
                'opt_a' => '14',
                'opt_b' => '16',
                'opt_c' => '18',
                'opt_d' => '20',
                'opt_e' => '22',
                'correct_opt' => 'c',
                'short_explanation' => '2(3) + 3(4) = 6 + 12 = 18.',
            ],
            [
                'question_text' => 'FPB (Faktor Persekutuan Besar) dari 12 dan 18 adalah...',
                'opt_a' => '2',
                'opt_b' => '3',
                'opt_c' => '4',
                'opt_d' => '6',
                'opt_e' => '9',
                'correct_opt' => 'd',
                'short_explanation' => 'Faktor 12: 1,2,3,4,6,12. Faktor 18: 1,2,3,6,9,18. FPB = 6.',
            ],
            [
                'question_text' => '25% dari 240 adalah...',
                'opt_a' => '48',
                'opt_b' => '50',
                'opt_c' => '60',
                'opt_d' => '72',
                'opt_e' => '80',
                'correct_opt' => 'c',
                'short_explanation' => '25/100 × 240 = 60.',
            ],
            [
                'question_text' => 'Sebuah lingkaran memiliki jari-jari 7 cm. Kelilingnya adalah... (π = 22/7)',
                'opt_a' => '22 cm',
                'opt_b' => '44 cm',
                'opt_c' => '66 cm',
                'opt_d' => '154 cm',
                'opt_e' => '308 cm',
                'correct_opt' => 'b',
                'short_explanation' => 'Keliling = 2πr = 2 × (22/7) × 7 = 44 cm.',
            ],
        ];
    }

    private function bahasaIndonesiaQuestions(): array
    {
        return [
            [
                'question_text' => 'Kalimat yang menggunakan tanda baca yang tepat adalah...',
                'opt_a' => '"Saya berkata, bahwa dia pergi."',
                'opt_b' => '"Saya berkata bahwa dia pergi."',
                'opt_c' => '"Saya berkata bahwa, dia pergi."',
                'opt_d' => '"Saya berkata, bahwa, dia pergi."',
                'opt_e' => '"Saya berkata; bahwa dia pergi."',
                'correct_opt' => 'b',
                'short_explanation' => 'Kata penghubung "bahwa" tidak didahului tanda koma jika bukan anak kalimat keterangan.',
            ],
            [
                'question_text' => 'Sinonim dari kata "cerdas" adalah...',
                'opt_a' => 'Lambat',
                'opt_b' => 'Pandai',
                'opt_c' => 'Kuat',
                'opt_d' => 'Rajin',
                'opt_e' => 'Berani',
                'correct_opt' => 'b',
                'short_explanation' => '"Cerdas" bersinonim dengan "pandai" atau "pintar".',
            ],
            [
                'question_text' => 'Antonim dari kata "optimis" adalah...',
                'opt_a' => 'Realistis',
                'opt_b' => 'Gembira',
                'opt_c' => 'Pesimis',
                'opt_d' => 'Semangat',
                'opt_e' => 'Percaya diri',
                'correct_opt' => 'c',
                'short_explanation' => 'Kebalikan dari "optimis" (berharap yang baik) adalah "pesimis" (berharap yang buruk).',
            ],
            [
                'question_text' => 'Penulisan kata serapan dari bahasa Inggris "efficient" yang tepat adalah...',
                'opt_a' => 'Efisien',
                'opt_b' => 'Efektif',
                'opt_c' => 'Efisiensi',
                'opt_d' => 'Efektivitas',
                'opt_e' => 'Efesien',
                'correct_opt' => 'a',
                'short_explanation' => 'Kata serapan "efficient" dalam KBBI ditulis "efisien".',
            ],
            [
                'question_text' => 'Paragraf yang kalimat utamanya berada di awal paragraf disebut...',
                'opt_a' => 'Paragraf deduktif',
                'opt_b' => 'Paragraf induktif',
                'opt_c' => 'Paragraf campuran',
                'opt_d' => 'Paragraf deskriptif',
                'opt_e' => 'Paragraf naratif',
                'correct_opt' => 'a',
                'short_explanation' => 'Paragraf deduktif dimulai dengan kalimat utama (umum) lalu diikuti kalimat penjelas (khusus).',
            ],
        ];
    }

    private function penalaranUmumQuestions(): array
    {
        return [
            [
                'question_text' => 'Premis 1: Semua kucing adalah mamalia. Premis 2: Si Belang adalah kucing. Kesimpulannya...',
                'opt_a' => 'Si Belang mungkin mamalia',
                'opt_b' => 'Si Belang adalah mamalia',
                'opt_c' => 'Semua mamalia adalah kucing',
                'opt_d' => 'Si Belang bukan mamalia',
                'opt_e' => 'Tidak dapat disimpulkan',
                'correct_opt' => 'b',
                'short_explanation' => 'Dari silogisme deduktif: Semua A=B, X=A, maka X=B. Si Belang adalah mamalia.',
            ],
            [
                'question_text' => 'Jika P → Q dan Q → R, maka kesimpulan yang valid adalah...',
                'opt_a' => 'P → R',
                'opt_b' => 'R → P',
                'opt_c' => 'Q → P',
                'opt_d' => 'R → Q',
                'opt_e' => 'Tidak ada hubungan antara P dan R',
                'correct_opt' => 'a',
                'short_explanation' => 'Aturan silogisme hipotetis: jika P→Q dan Q→R, maka P→R.',
            ],
            [
                'question_text' => '"Semua A adalah B. Tidak ada B yang adalah C." Kesimpulan yang tepat adalah...',
                'opt_a' => 'Semua A adalah C',
                'opt_b' => 'Tidak ada A yang adalah C',
                'opt_c' => 'Sebagian A adalah C',
                'opt_d' => 'Sebagian B adalah C',
                'opt_e' => 'Semua C adalah A',
                'correct_opt' => 'b',
                'short_explanation' => 'Karena A⊆B dan B∩C=∅, maka A∩C=∅, artinya tidak ada A yang C.',
            ],
            [
                'question_text' => 'Jika "hari ini hujan" dan "hujan menyebabkan banjir", maka...',
                'opt_a' => 'Hari ini tidak banjir',
                'opt_b' => 'Mungkin terjadi banjir',
                'opt_c' => 'Hari ini terjadi banjir',
                'opt_d' => 'Banjir tidak terjadi hari ini',
                'opt_e' => 'Tidak dapat disimpulkan',
                'correct_opt' => 'c',
                'short_explanation' => 'Modus ponens: P benar dan P→Q, maka Q benar. Hujan terjadi dan hujan→banjir, jadi banjir terjadi.',
            ],
            [
                'question_text' => 'Dari pernyataan "Jika bekerja keras maka sukses", pernyataan yang setara (ekuivalen) adalah...',
                'opt_a' => 'Jika tidak sukses maka tidak bekerja keras',
                'opt_b' => 'Jika sukses maka bekerja keras',
                'opt_c' => 'Jika tidak bekerja keras maka tidak sukses',
                'opt_d' => 'Bekerja keras selalu sukses tanpa pengecualian',
                'opt_e' => 'Bisa sukses tanpa bekerja keras',
                'correct_opt' => 'a',
                'short_explanation' => 'Kontraposisi dari P→Q adalah ¬Q→¬P, yang nilainya setara. Jadi "tidak sukses → tidak bekerja keras".',
            ],
        ];
    }
}
