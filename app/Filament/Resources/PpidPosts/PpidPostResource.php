<?php

namespace App\Filament\Resources\PpidPosts;

use App\Filament\Resources\PpidPosts\Pages\CreatePpidPost;
use App\Filament\Resources\PpidPosts\Pages\EditPpidPost;
use App\Filament\Resources\PpidPosts\Pages\ListPpidPosts;
use App\Filament\Resources\PpidPosts\Schemas\PpidPostForm;
use App\Filament\Resources\PpidPosts\Tables\PpidPostsTable;
use App\Models\PpidPost;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PpidPostResource extends Resource
{
    protected static ?string $model = PpidPost::class;
    protected static ?string $modelLabel = 'Post PPID';
    protected static ?string $pluralModelLabel = 'Post PPID';
    protected static ?string $recordTitleAttribute = 'title';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::DocumentText;
    protected static string | UnitEnum | null $navigationGroup = 'Informasi Publik';
    protected static ?int $navigationSort = 1;


    public static function form(Schema $schema): Schema
    {
        return PpidPostForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PpidPostsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\CategoriesRelationManager::class,
            RelationManagers\TagsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPpidPosts::route('/'),
            'create' => CreatePpidPost::route('/create'),
            'edit' => EditPpidPost::route('/{record}/edit'),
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
