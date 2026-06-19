<?php

namespace App\Filament\Widgets;

use App\Models\Profile;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProfileCompletion extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $profile = Profile::first();

        $fields = [
            $profile?->username,
            $profile?->photo_profile,
            $profile?->short_bio,
            $profile?->location,
        ];

        $filled = collect($fields)
            ->filter()
            ->count();

        $percentage = ($filled / count($fields)) * 100;

        return [

            Stat::make(
                'Profile Completion',
                round($percentage) . '%'
            )
                ->description('Portfolio readiness')
                ->color('success'),

        ];
    }
}