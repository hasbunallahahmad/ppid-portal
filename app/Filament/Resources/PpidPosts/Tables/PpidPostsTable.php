<?php

namespace App\Filament\Resources\PpidPosts\Tables;

use App\Models\PpidPost;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\ActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\Column;
use Filament\Tables\Filters\Filter;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Actions\ForceDeleteBulkAction;

class PpidPostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->limit(50)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 50) {
                            return null;
                        }
                        return $state;
                    }),
                TextColumn::make('category')
                    ->label('Kategori PPID')
                    ->badge()
                    ->formatStateUsing(fn($state) => match ($state) {
                        'berkala' => 'Berkala',
                        'setiap_saat' => 'Setiap Saat',
                        'dikecualikan' => 'Dikecualikan',
                        'serta_merta' => 'Serta Merta',
                        default => $state,
                    })
                    ->colors([
                        'success' => 'berkala',
                        'warning' => 'setiap_saat',
                        'danger' => 'dikecualikan',
                        'primary' => 'serta_merta',
                    ]),
                TextColumn::make('user.name')
                    ->label('Penulis')
                    ->sortable()
                    ->searchable(),
                IconColumn::make('is_published')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
                TextColumn::make('published_at')
                    ->label('Dipublikasi')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('views_count')
                    ->label('Dilihat')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
                SelectFilter::make('category')
                    ->label('Kategori')
                    ->options([
                        'berkala' => 'Berkala',
                        'setiap_saat' => 'Setiap Saat',
                        'dikecualikan' => 'Dikecualikan',
                        'serta_merta' => 'Serta Merta',
                    ]),
                SelectFilter::make('user_id')
                    ->label('Penulis')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),
                Filter::make('is_published')
                    ->label('Hanya yang dipublikasi')
                    ->query(fn(Builder $query) => $query->where('is_published', true)),
                Filter::make('unpublished')
                    ->label('Belum dipublikasi')
                    ->query(fn(Builder $query) => $query->where('is_published', false)),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    DeleteAction::make(),
                    Action::make('preview')
                        ->label('Preview')
                        // ->url(fn(PpidPost $record): string => route('ppid.show', $record))
                        ->openUrlInNewTab()
                        ->icon('heroicon-o-eye'),
                ])
            ])
            ->toolbarActions([
                CreateAction::make(),
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    BulkAction::make('publish')
                        ->label('Publikasikan')
                        ->color('success')
                        ->icon('heroicon-o-check-circle')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['is_published' => true, 'published_at' => now()]);
                            });
                        }),
                    BulkAction::make('unpublish')
                        ->label('Unpublikasikan')
                        ->color('primary')
                        ->icon('heroicon-o-x-circle')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['is_published' => false, 'published_at' => null]);
                            });
                        })
                    // ForceDeleteBulkAction::make(),
                    // RestoreBulkAction::make(),
                ])
            ])
            ->defaultSort('published_at', 'desc');
    }
}
