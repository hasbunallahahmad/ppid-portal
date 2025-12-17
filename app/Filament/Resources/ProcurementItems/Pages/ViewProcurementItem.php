<?php

namespace App\Filament\Resources\ProcurementItems\Pages;

use Filament\Schemas\Schema;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Resources\ProcurementItems\ProcurementItemResource;
use App\Filament\Resources\ProcurementItems\Schemas\ProcurementItemInfolist;
use Filament\Actions\Action;

class ViewProcurementItem extends ViewRecord
{
    protected static string $resource = ProcurementItemResource::class;
    public function infolist(Schema $schema): Schema
    {
        return ProcurementItemInfolist::configure($schema);
    }
    protected function getHeaderActions(): array
    {
        return [
            // EditAction::make(),
            Action::make('back')
                ->label('Kembali')
                ->icon('heroicon-o-arrow-left')
                ->color('secondary')
                ->url(fn(): string => static::getResource()::getUrl('index')),
        ];
    }
}
