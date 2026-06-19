<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SkillResource\Pages;
use App\Models\Skill;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SkillResource extends Resource
{
    protected static ?string $model = Skill::class;

    protected static ?string $navigationIcon = 'heroicon-o-command-line';

    protected static ?string $navigationGroup = 'Portfolio Management';

    public static function form(Form $form): Form
{
    return $form
        ->schema([

            Forms\Components\Select::make('user_id')
                ->relationship('user', 'name')
                ->required()
                ->searchable(),

            Forms\Components\TextInput::make('skill_name')
                ->label('Skill Name')
                ->required()
                ->maxLength(255),

            Forms\Components\Select::make('category')
                ->options([
                    'Frontend' => 'Frontend',
                    'Backend' => 'Backend',
                    'Database' => 'Database',
                    'Framework' => 'Framework',
                    'Tools' => 'Tools',
                ])
                ->required(),

            Forms\Components\TextInput::make('proficiency_level')
    ->label('Proficiency (%)')
    ->numeric()
    ->minValue(0)
    ->maxValue(100)
    ->suffix('%')
    ->helperText('Masukkan nilai 0 - 100')
    ->required(),

        ]);
}

    public static function table(Table $table): Table
{
    return $table
        ->columns([

            Tables\Columns\TextColumn::make('user.name')
                ->label('User')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('skill_name')
                ->label('Skill')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('category')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'Frontend' => 'info',
                    'Backend' => 'success',
                    'Database' => 'warning',
                    'Framework' => 'primary',
                    'Tools' => 'gray',
                    default => 'secondary',
                })
                ->sortable(),

            Tables\Columns\TextColumn::make('proficiency_level')
                ->label('Level')
                ->suffix('%')
                ->sortable()
                ->color(fn ($state) => $state >= 80 ? 'success' : 'warning'),

            Tables\Columns\TextColumn::make('created_at')
                ->label('Created')
                ->dateTime('d M Y')
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),

        ])

        ->filters([

            Tables\Filters\SelectFilter::make('category')
                ->options([
                    'Frontend' => 'Frontend',
                    'Backend' => 'Backend',
                    'Database' => 'Database',
                    'Framework' => 'Framework',
                    'Tools' => 'Tools',
                ]),

        ])

        ->actions([
            Tables\Actions\ViewAction::make(),
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])

        ->bulkActions([
            Tables\Actions\DeleteBulkAction::make(),
        ])

        ->defaultSort('created_at', 'desc');
}

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSkills::route('/'),
            'create' => Pages\CreateSkill::route('/create'),
            'edit' => Pages\EditSkill::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
{
    return static::getModel()::count();
}
}