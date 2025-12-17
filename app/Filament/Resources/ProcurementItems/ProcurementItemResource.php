<?php

namespace App\Filament\Resources\ProcurementItems;

use UnitEnum;
use BackedEnum;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use App\Models\ProcurementItem;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\ProcurementItems\Pages\EditProcurementItem;
use App\Filament\Resources\ProcurementItems\Pages\ViewProcurementItem;
use App\Filament\Resources\ProcurementItems\Pages\ListProcurementItems;
use App\Filament\Resources\ProcurementItems\Pages\CreateProcurementItem;
use App\Filament\Resources\ProcurementItems\Schemas\ProcurementItemForm;
use App\Filament\Resources\ProcurementItems\Tables\ProcurementItemsTable;

class ProcurementItemResource extends Resource
{
    protected static ?string $model = ProcurementItem::class;
    protected static ?string $modelLabel = 'Pengadaan';
    protected static ?string $pluralModelLabel = 'Pengadaan';
    protected static ?string $recordTitleAttribute = 'title';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::ShoppingCart;
    protected static string|UnitEnum|null $navigationGroup = 'Informasi Publik';
    protected static ?int $navigationSort = 2;
    public static function form(Schema $schema): Schema
    {
        return ProcurementItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProcurementItemsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\DetailsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProcurementItems::route('/'),
            'create' => CreateProcurementItem::route('/create'),
            'view' => ViewProcurementItem::route('/{record}'),
            'edit' => EditProcurementItem::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'primary';
    }
}
