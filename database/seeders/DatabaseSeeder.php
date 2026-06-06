<?php

namespace Database\Seeders;

use App\Enums\SubscriptionStatus;
use App\Models\Plan;
use App\Models\Subscription;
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

        $userOnboarding = User::create([
            'name' => 'User Onboarding',
            'email' => 'onboarding@cetar.test',
            'password' => Hash::make('password'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        $planMonthly = Plan::create([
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

        // Mid-onboarding test subscription: plan selected, awaiting DOKU payment
        Subscription::create([
            'user_id' => $userOnboarding->id,
            'plan_id' => $planMonthly->id,
            'status' => SubscriptionStatus::Pending,
            'invoice_number' => Subscription::generateInvoiceNumber(),
        ]);

        $this->call(CourseSeeder::class);
    }
}
