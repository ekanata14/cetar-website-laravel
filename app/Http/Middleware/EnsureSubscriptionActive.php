<?php

namespace App\Http\Middleware;

use App\Enums\QuizAttemptStatus;
use App\Enums\SubscriptionStatus;
use App\Models\UserQuizAttempt;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSubscriptionActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->isAdmin()) {
            return $next($request);
        }

        // Livewire updates are not page-entry — never block them
        if ($request->is('livewire/update')) {
            return $next($request);
        }

        // Allow onboarding routes when the flow is in progress
        if (session('onboarding_in_progress') && $request->routeIs('onboarding.*')) {
            return $next($request);
        }

        // Allow re-entry to an in-progress attempt even after subscription expires
        $attemptId = $request->route('attempt');
        if ($attemptId) {
            $hasActiveAttempt = UserQuizAttempt::where('id', $attemptId)
                ->where('user_id', $user->id)
                ->where('status', QuizAttemptStatus::InProgress)
                ->exists();

            if ($hasActiveAttempt) {
                return $next($request);
            }
        }

        $hasActiveSubscription = $user->subscriptions()
            ->where('status', SubscriptionStatus::Active)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->exists();

        if (! $hasActiveSubscription) {
            return redirect()->route('onboarding.select-plan')
                ->with('error', 'Akses memerlukan langganan aktif.');
        }

        return $next($request);
    }
}
