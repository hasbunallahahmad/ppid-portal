<?php

namespace App\Filament\Resources\UserLandingPages\Pages;

use App\Filament\Resources\UserLandingPageResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateUserLandingPage extends CreateRecord
{
    protected static string $resource = UserLandingPageResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
