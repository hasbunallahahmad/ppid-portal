<?php

namespace App\Filament\Resources\PpidPosts\Pages;

use App\Filament\Resources\PpidPosts\PpidPostResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPpidPosts extends ListRecords
{
    protected static string $resource = PpidPostResource::class;

    // protected function getHeaderActions(): array
    // {
    //     return [
    //         CreateAction::make(),
    //     ];
    // }
}
