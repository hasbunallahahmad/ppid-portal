<?php

namespace App\Filament\Resources\InformationRequests;

use UnitEnum;
use BackedEnum;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use App\Models\InformationRequest;
use Filament\Support\Icons\Heroicon;
use App\Filament\Resources\InformationRequests\Pages\EditInformationRequest;
use App\Filament\Resources\InformationRequests\Pages\ViewInformationRequest;
use App\Filament\Resources\InformationRequests\Pages\ListInformationRequests;
use App\Filament\Resources\InformationRequests\Pages\CreateInformationRequest;
use App\Filament\Resources\InformationRequests\Schemas\InformationRequestForm;
use App\Filament\Resources\InformationRequests\Tables\InformationRequestsTable;

class InformationRequestResource extends Resource
{
    protected static ?string $model = InformationRequest::class;
    protected static ?string $modelLabel = 'Permohonan Informasi';
    protected static ?string $pluralModelLabel = 'Permohonan Informasi';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::InboxArrowDown;
    protected static string|UnitEnum|null $navigationGroup = 'Layanan PPID';
    protected static ?string $recordTitleAttribute = 'request_number';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return InformationRequestForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return InformationRequestsTable::configure($table);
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
            'index' => ListInformationRequests::route('/'),
            'create' => CreateInformationRequest::route('/create'),
            'view' => ViewInformationRequest::route('/{record}'),
            'edit' => EditInformationRequest::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'pending')->count();
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }
}
