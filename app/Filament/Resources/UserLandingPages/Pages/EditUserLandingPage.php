<?php

namespace App\Filament\Resources\UserLandingPages\Pages;

use App\Filament\Resources\UserLandingPageResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditUserLandingPage extends EditRecord
{
    protected static string $resource = UserLandingPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\ForceDeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
