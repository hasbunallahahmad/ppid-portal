<?php

namespace App\Filament\Resources\BudgetTransparencies;

use App\Filament\Resources\BudgetTransparencies\Pages\CreateBudgetTransparency;
use App\Filament\Resources\BudgetTransparencies\Pages\EditBudgetTransparency;
use App\Filament\Resources\BudgetTransparencies\Pages\ListBudgetTransparencies;
use App\Filament\Resources\BudgetTransparencies\Schemas\BudgetTransparencyForm;
use App\Filament\Resources\BudgetTransparencies\Tables\BudgetTransparenciesTable;
use App\Models\BudgetTransparency;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BudgetTransparencyResource extends Resource
{
    protected static ?string $model = BudgetTransparency::class;
    protected static ?string $modelLabel = 'Transparansi Anggaran';
    protected static ?string $pluralModelLabel = 'Transparansi Anggaran';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::Banknotes;
    protected static string | UnitEnum | null $navigationGroup = 'Informasi Publik';
    protected static ?string $recordTitleAttribute = 'program_name';
    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return BudgetTransparencyForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BudgetTransparenciesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBudgetTransparencies::route('/'),
            'create' => CreateBudgetTransparency::route('/create'),
            'view' => Pages\ViewBudget::route('/{record}'),
            'edit' => EditBudgetTransparency::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'success';
    }
}
