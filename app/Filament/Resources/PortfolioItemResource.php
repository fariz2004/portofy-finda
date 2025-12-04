<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PortfolioItemResource\Pages;
use App\Models\PortfolioItem;
use App\Models\Profile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PortfolioItemResource extends Resource
{
    protected static ?string $model = PortfolioItem::class;
    protected static ?string $navigationGroup = 'Portfolio';
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?int $navigationSort = -70;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('profile_id')
                ->relationship('profile', 'full_name')
                ->required()
                ->default(fn () => Profile::query()->oldest('id')->value('id'))
                ->disabled()
                ->dehydrated(true)
                ->helperText(fn () => Profile::count() === 0
                    ? '⚠️ Buat Profile terlebih dahulu.'
                    : null),

            Forms\Components\TextInput::make('title')
                ->required()
                ->maxLength(255),

            Forms\Components\FileUpload::make('image')
                ->image()
                ->directory('portfolio')
                ->maxSize(10048)
                ->visibility('public')
                ->helperText('Unggah 1 gambar (≤ 10 MB).'),

            Forms\Components\Toggle::make('is_active')
                ->default(true)
                ->label('Active'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            Tables\Columns\TextColumn::make('profile.full_name')
                ->label('Profile'),
            Tables\Columns\ImageColumn::make('image')
                ->disk('public')
                ->square()
                ->state(function ($record) {
                    if (is_array($record->image)) {
                        return $record->image[0] ?? null;
                    }

                    return $record->image;
                }),
            Tables\Columns\TextColumn::make('title')
                ->searchable()
                ->sortable(),
            Tables\Columns\IconColumn::make('is_active')
                ->boolean()
                ->label('Active'),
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
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListPortfolioItems::route('/'),
            'create' => Pages\CreatePortfolioItem::route('/create'),
            'edit' => Pages\EditPortfolioItem::route('/{record}/edit'),
        ];
    }
}
