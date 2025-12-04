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
    protected static ?string $navigationGroup = 'Portfolio';
    protected static ?int $navigationSort = -100;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Profile')
                ->schema([
                    Forms\Components\TextInput::make('full_name')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('main_role')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\FileUpload::make('hero_image')
                        ->image()
                        ->disk('public')
                        ->directory('profile/hero')
                        ->required(),
                    Forms\Components\Textarea::make('hero_description')
                        ->rows(3)
                        ->required(),
                ])->columns(2),

            Forms\Components\Section::make('About')
                ->schema([
                    Forms\Components\Textarea::make('about_description')
                        ->rows(4)
                        ->required(),
                    Forms\Components\TextInput::make('quote_description')
                        ->label('Quote')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('quote_maker')
                        ->label('Quote Author')
                        ->maxLength(255),
                ]),

            Forms\Components\Section::make('Contact & Social')
                ->schema([
                    Forms\Components\TextInput::make('email')
                        ->email()
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('phone')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('address')
                        ->maxLength(255),

                    Forms\Components\TextInput::make('link_facebook')
                        ->label('Facebook')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('link_x')
                        ->label('X (Twitter)')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('link_instagram')
                        ->label('Instagram')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('link_tiktok')
                        ->label('TikTok')
                        ->maxLength(255),
                ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('full_name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('main_role')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->toggleable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([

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
            'index' => Pages\ListProfiles::route('/'),
            'create' => Pages\CreateProfile::route('/create'),
            'edit' => Pages\EditProfile::route('/{record}/edit'),
        ];
    }
}
