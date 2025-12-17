<?php

namespace App\Filament\Resources\BudgetTransparencies\Pages;

use Filament\Actions\Action;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Resources\Budgets\Schemas\BudgetInfolist;
use App\Filament\Resources\BudgetTransparencies\BudgetTransparencyResource;

class ViewBudget extends ViewRecord
{
    protected static string $resource = BudgetTransparencyResource::class;
    public function infolist(Schema $schema): Schema
    {
        return BudgetInfolist::configure($schema);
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
