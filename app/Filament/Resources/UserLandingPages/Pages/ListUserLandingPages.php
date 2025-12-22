<?php

namespace App\Filament\Resources\UserLandingPages\Pages;

use App\Filament\Resources\UserLandingPageResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUserLandingPages extends ListRecords
{
    protected static string $resource = UserLandingPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Buat Landing Page'),
        ];
    }
}
