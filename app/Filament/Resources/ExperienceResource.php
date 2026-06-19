<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExperienceResource\Pages;
use App\Models\Experience;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ExperienceResource extends Resource
{
    protected static ?string $model = Experience::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationGroup = 'Portfolio Management';

    public static function form(Form $form): Form
{
    return $form
        ->schema([

            Forms\Components\Select::make('user_id')
                ->relationship('user', 'name')
                ->searchable()
                ->required(),

            Forms\Components\TextInput::make('position_title')
                ->label('Position')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('organization_name')
                ->label('Company / Organization')
                ->required()
                ->maxLength(255),

            Forms\Components\Select::make('experience_type')
                ->options([
                    'Full Time' => 'Full Time',
                    'Part Time' => 'Part Time',
                    'Internship' => 'Internship',
                    'Freelance' => 'Freelance',
                    'Volunteer' => 'Volunteer',
                ])
                ->required(),

            Forms\Components\DatePicker::make('start_date')
                ->required(),

            Forms\Components\DatePicker::make('end_date')
                ->hidden(fn ($get) => $get('is_current'))
                ->required(fn ($get) => !$get('is_current')),

            Forms\Components\Toggle::make('is_current')
                ->label('Currently Working Here')
                ->default(false)
                ->live(),

            Forms\Components\Textarea::make('description')
                ->rows(4)
                ->columnSpanFull(),

        ]);
}

    public static function table(Table $table): Table
{
    return $table
        ->columns([

            Tables\Columns\TextColumn::make('position_title')
                ->label('Position')
                ->searchable()
                ->sortable()
                ->weight('bold'),

            Tables\Columns\TextColumn::make('organization_name')
                ->label('Company')
                ->searchable(),

            Tables\Columns\BadgeColumn::make('experience_type')
                ->colors([
                    'primary',
                ]),

            Tables\Columns\IconColumn::make('is_current')
                ->label('Current')
                ->boolean(),

            Tables\Columns\TextColumn::make('start_date')
                ->date('M Y')
                ->sortable(),

            Tables\Columns\TextColumn::make('end_date')
                ->label('End')
                ->formatStateUsing(fn ($state, $record) =>
                    $record->is_current
                        ? 'Present'
                        : date('M Y', strtotime($state))
                ),

        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\DeleteBulkAction::make(),
        ]);
}

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExperiences::route('/'),
            'create' => Pages\CreateExperience::route('/create'),
            'edit' => Pages\EditExperience::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
{
    return static::getModel()::count();
}

}