<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserLandingPages\Pages\CreateUserLandingPage;
use App\Filament\Resources\UserLandingPages\Pages\EditUserLandingPage;
use App\Filament\Resources\UserLandingPages\Pages\ListUserLandingPages;
use App\Filament\Resources\UserLandingPages\Schemas\UserLandingPageForm;
use App\Filament\Resources\UserLandingPages\Tables\UserLandingPageTable;
use App\Models\UserLandingPage;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserLandingPageResource extends Resource
{
    protected static ?string $model = UserLandingPage::class;

    protected static ?string $modelLabel = 'Landing Page';
    protected static ?string $pluralModelLabel = 'Landing Pages';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::GlobeAlt;
    protected static string | UnitEnum | null $navigationGroup = 'Manajemen Halaman';
    protected static ?string $recordTitleAttribute = 'title';
    protected static ?int $navigationSort = 10;

    public static function form(Schema $schema): Schema
    {
        return UserLandingPageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UserLandingPageTable::configure($table);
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
            'index' => ListUserLandingPages::route('/'),
            'create' => CreateUserLandingPage::route('/create'),
            'edit' => EditUserLandingPage::route('/{record}/edit'),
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
        return static::getModel()::where('is_published', true)->count();
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['title', 'slug', 'user.name'];
    }

    public static function getGlobalSearchResultDetails($record): array
    {
        return [
            'User' => $record->user->name,
            'Slug' => $record->slug,
        ];
    }

    public static function getGlobalSearchEloquentQuery(): Builder
    {
        return parent::getGlobalSearchEloquentQuery()
            ->with(['user']);
    }
}
