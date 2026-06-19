<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProfileResource\Pages;
use App\Models\Profile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProfileResource extends Resource
{
    protected static ?string $model = Profile::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';

    protected static ?string $navigationGroup = 'Portfolio Management';

    public static function form(Form $form): Form
{
    return $form
        ->schema([

            Forms\Components\Select::make('user_id')
                ->relationship('user', 'name')
                ->searchable()
                ->required(),

            Forms\Components\FileUpload::make('photo_profile')
                ->label('Profile Photo')
                ->image()
                ->directory('profiles')
                ->imagePreviewHeight('200')
                ->openable()
                ->downloadable(),

            Forms\Components\TextInput::make('username')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255),

            Forms\Components\Textarea::make('short_bio')
                ->rows(3)
                ->columnSpanFull(),

            Forms\Components\Textarea::make('professional_vision')
                ->label('Vision')
                ->rows(4)
                ->columnSpanFull(),

            Forms\Components\Textarea::make('mission')
                ->rows(4)
                ->columnSpanFull(),

            Forms\Components\TextInput::make('location')
                ->maxLength(255),

            Forms\Components\DatePicker::make('date_of_birth'),

        ]);
}

    public static function table(Table $table): Table
{
    return $table
        ->columns([

            Tables\Columns\ImageColumn::make('photo_profile')
                ->label('Photo')
                ->circular()
                ->size(60),

            Tables\Columns\TextColumn::make('user.name')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('username')
                ->searchable()
                ->sortable()
                ->weight('bold'),

            Tables\Columns\TextColumn::make('location')
                ->searchable(),

            Tables\Columns\TextColumn::make('date_of_birth')
                ->date('d M Y'),

            Tables\Columns\TextColumn::make('created_at')
                ->date('d M Y')
                ->sortable(),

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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProfiles::route('/'),
            'create' => Pages\CreateProfile::route('/create'),
            'edit' => Pages\EditProfile::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
{
    return static::getModel()::count();
}

}