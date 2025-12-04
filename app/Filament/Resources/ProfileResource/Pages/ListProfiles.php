<?php

namespace App\Filament\Resources\ProfileResource\Pages;

use App\Filament\Resources\ProfileResource;
use App\Models\Profile;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProfiles extends ListRecords
{
    protected static string $resource = ProfileResource::class;

    public function mount(): void
    {
        $profile = Profile::query()->first();

        if ($profile) {
            $this->redirect(static::getResource()::getUrl('edit', ['record' => $profile]));
        }
    }

    protected function getHeaderActions(): array
    {
        if (Profile::count() === 0) {
            return [
                Actions\CreateAction::make(),
            ];
        }

        return [];
    }
}
