<?php

namespace App\Filament\Resources\Events\Pages;

use Filament\Actions\Action;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Resources\Events\EventResource;
use App\Filament\Resources\Events\Schemas\EventInfolist;

class ViewEvent extends ViewRecord
{
    protected static string $resource = EventResource::class;

    public function infolist(Schema $schema): Schema
    {
        return EventInfolist::configure($schema);
    }
    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Kembali')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(fn(): string => static::getResource()::getUrl('index')),
        ];
    }
}
