<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RoleResource\Pages;
use App\Models\Profile;
use App\Models\Role;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RoleResource extends Resource
{
    protected static ?string $model = Role::class;
    protected static ?string $navigationGroup = 'Portfolio';
    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?int $navigationSort = -90;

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

            Forms\Components\TextInput::make('role_name')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('percentage')
                ->label('Percentage')
                ->numeric()
                ->minValue(0)
                ->maxValue(100)
                ->required()
                ->helperText('Isi angka 0–100')
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('profile.full_name')
                    ->label('Profile')
                    ->sortable(),
                Tables\Columns\TextColumn::make('role_name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('percentage')
                    ->label('percentage'),
            ])
            ->filters([])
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
            'index' => Pages\ListRoles::route('/'),
            'create' => Pages\CreateRole::route('/create'),
            'edit' => Pages\EditRole::route('/{record}/edit'),
        ];
    }
}
