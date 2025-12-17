<?php

namespace App\Filament\Resources\InformationRequests\Pages;

use Filament\Actions\Action;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Resources\InformationRequests\InformationRequestResource;
use App\Filament\Resources\InformationRequests\Schemas\InformationRequestInfolist;

class ViewInformationRequest extends ViewRecord
{
    protected static string $resource = InformationRequestResource::class;

    public function infolist(Schema $schema): Schema
    {
        return InformationRequestInfolist::configure($schema);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Kembali')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(fn(): string => static::getResource()::getUrl('index')),
            EditAction::make(),

            // Custom Actions untuk workflow permohonan
            Action::make('process')
                ->label('Proses')
                ->icon('heroicon-o-arrow-path')
                ->color('info')
                ->visible(fn($record) => $record->status === 'pending')
                ->requiresConfirmation()
                ->action(fn($record) => $record->update(['status' => 'processing'])),

            Action::make('approve')
                ->label('Setujui')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->visible(fn($record) => $record->status === 'processing')
                ->requiresConfirmation()
                ->action(fn($record) => $record->update(['status' => 'approved'])),

            Action::make('reject')
                ->label('Tolak')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->visible(fn($record) => in_array($record->status, ['pending', 'processing']))
                ->requiresConfirmation()
                ->action(fn($record) => $record->update(['status' => 'rejected'])),
        ];
    }
}
