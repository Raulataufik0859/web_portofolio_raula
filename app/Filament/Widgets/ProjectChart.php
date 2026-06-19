<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use Filament\Widgets\ChartWidget;

class ProjectChart extends ChartWidget
{
    protected static ?string $heading = 'Projects Per Year';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Projects',
                    'data' => [1, 2, 3],
                ],
            ],
            'labels' => ['2024', '2025', '2026'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}