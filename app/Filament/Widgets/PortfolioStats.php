<?php

namespace App\Filament\Widgets;

use App\Models\Contact;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PortfolioStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [

            Stat::make('Projects', Project::count())
                ->description('Total Portfolio Projects')
                ->descriptionIcon('heroicon-m-code-bracket')
                ->color('success'),

            Stat::make('Skills', Skill::count())
                ->description('Technical Skills')
                ->descriptionIcon('heroicon-m-bolt')
                ->color('primary'),

            Stat::make('Experiences', Experience::count())
                ->description('Work Experiences')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('warning'),

            Stat::make('Contacts', Contact::count())
                ->description('Contact Channels')
                ->descriptionIcon('heroicon-m-phone')
                ->color('danger'),

        ];
    }
}