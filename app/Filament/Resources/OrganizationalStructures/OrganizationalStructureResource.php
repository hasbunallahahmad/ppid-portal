<?php

namespace App\Filament\Resources\OrganizationalStructures;

use App\Filament\Resources\OrganizationalStructures\Pages\CreateOrganizationalStructure;
use App\Filament\Resources\OrganizationalStructures\Pages\EditOrganizationalStructure;
use App\Filament\Resources\OrganizationalStructures\Pages\ListOrganizationalStructures;
use App\Filament\Resources\OrganizationalStructures\Pages\ViewOrganizationalStructure;
use App\Filament\Resources\OrganizationalStructures\Schemas\OrganizationalStructureForm;
use App\Filament\Resources\OrganizationalStructures\Schemas\OrganizationalStructureInfolist;
use App\Filament\Resources\OrganizationalStructures\Tables\OrganizationalStructuresTable;
use App\Models\OrganizationalStructure;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OrganizationalStructureResource extends Resource
{
    protected static ?string $model = OrganizationalStructure::class;
    protected static ?string $modelLabel = 'Struktur Organisasi';
    protected static ?string $pluralModelLabel = 'Struktur Organisasi';
    protected static ?string $recordTitleAttribute = 'name';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::BuildingOffice2;
    protected static string | UnitEnum | null $navigationGroup = 'Informasi Publik';
    protected static ?int $navigationSort = 6;

    public static function form(Schema $schema): Schema
    {
        return OrganizationalStructureForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return OrganizationalStructureInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OrganizationalStructuresTable::configure($table);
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
            'index' => ListOrganizationalStructures::route('/'),
            'create' => CreateOrganizationalStructure::route('/create'),
            'view' => ViewOrganizationalStructure::route('/{record}'),
            'edit' => EditOrganizationalStructure::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('is_active', true)->count();
    }
}
