<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon =
    'heroicon-o-code-bracket';

    protected static ?string $navigationGroup = 'Portfolio Management';

    protected static ?string $navigationLabel = 'Projects';

    protected static ?string $modelLabel = 'Project';

    protected static ?string $pluralModelLabel = 'Projects';

    public static function form(Form $form): Form
{
    return $form
        ->schema([

            Forms\Components\Select::make('user_id')
                ->relationship('user', 'name')
                ->searchable()
                ->required(),

            Forms\Components\TextInput::make('project_title')
                ->required()
                ->maxLength(255)
                ->placeholder('Portfolio Website'),

            Forms\Components\Select::make('project_type')
                ->options([
                    'Website' => 'Website',
                    'Mobile App' => 'Mobile App',
                    'Desktop App' => 'Desktop App',
                    'API' => 'API',
                ])
                ->searchable()
                ->required(),

            Forms\Components\Textarea::make('description')
                ->rows(5)
                ->columnSpanFull(),

            Forms\Components\FileUpload::make('thumbnail')
                ->image()
                ->directory('projects')
                ->imagePreviewHeight('200')
                ->downloadable()
                ->openable(),

            Forms\Components\TextInput::make('project_url')
                ->label('Demo URL')
                ->url()
                ->placeholder('https://project-demo.com'),

            Forms\Components\TextInput::make('github_url')
                ->label('GitHub URL')
                ->url()
                ->placeholder('https://github.com/username/project'),

        ]);
}

    public static function table(Table $table): Table
{
    return $table
        ->columns([

            Tables\Columns\ImageColumn::make('thumbnail')
                ->square()
                ->size(60),

            Tables\Columns\TextColumn::make('project_title')
                ->searchable()
                ->sortable()
                ->weight('bold'),

            Tables\Columns\TextColumn::make('project_type')
                ->badge()
                ->sortable(),

            Tables\Columns\TextColumn::make('project_url')
                ->label('Demo')
                ->url(fn ($record) => $record->project_url)
                ->openUrlInNewTab()
                ->limit(20),

            Tables\Columns\TextColumn::make('github_url')
                ->label('GitHub')
                ->url(fn ($record) => $record->github_url)
                ->openUrlInNewTab()
                ->limit(20),

            Tables\Columns\TextColumn::make('created_at')
                ->date('d M Y')
                ->sortable(),

        ])
        ->filters([
            //
        ])
        ->actions([
            Tables\Actions\ViewAction::make(),
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\DeleteBulkAction::make(),
        ]);
}

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [

            'index' => Pages\ListProjects::route('/'),

            'create' => Pages\CreateProject::route('/create'),

            'edit' => Pages\EditProject::route('/{record}/edit'),

        ];
    }

    public static function getNavigationBadge(): ?string
{
    return static::getModel()::count();
}

}