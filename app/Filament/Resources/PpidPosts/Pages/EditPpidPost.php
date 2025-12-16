<?php

namespace App\Filament\Resources\PpidPosts\Pages;

use App\Filament\Resources\PpidPosts\PpidPostResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditPpidPost extends EditRecord
{
    protected static string $resource = PpidPostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
