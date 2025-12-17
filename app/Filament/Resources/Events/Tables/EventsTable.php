<?php

namespace App\Filament\Resources\Events\Tables;

use App\Models\Event;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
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

class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Judul Kegiatan')
                    ->searchable()
                    ->limit(40),
                TextColumn::make('event_type')
                    ->label('Jenis Kegiatan')
                    ->formatStateUsing(fn($state) => match ($state) {
                        'workshop' => 'Workshop',
                        'seminar' => 'Seminar',
                        'pelatihan' => 'Pelatihan',
                        'rapat' => 'Rapat',
                        'lomba' => 'Lomba',
                        'lainnya' => 'Lainnya',
                        default => $state,
                    })
                    ->badge(),
                TextColumn::make('start_date')
                    ->label('Tanggal Mulai')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('end_date')
                    ->label('Tanggal Mulai')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                IconColumn::make('is_featured')
                    ->label('Utama')
                    ->boolean()
                    ->trueIcon('heroicon-s-star')
                    ->falseIcon('heroicon-s-star-outline')
                    ->trueColor('warning')
                    ->falseColor('gray'),
                TextColumn::make('start_date')
                    ->label('Mulai')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('end_date')
                    ->label('Selesai')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('location')
                    ->label('Lokasi')
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('is_featured')
                    ->label('Utama')
                    ->boolean()
                    ->trueIcon('heroicon-o-star')
                    ->falseIcon('heroicon-o-star')
                    ->trueColor('warning')
                    ->falseColor('gray'),
                IconColumn::make('is_external')
                    ->label('Eksternal')
                    ->boolean(),
                TextColumn::make('organizer')
                    ->label('Penyelenggara')
                    ->limit(25)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                // TrashedFilter::make(),
                SelectFilter::make('event_type')
                    ->label('Jenis Kegiatan')
                    ->options([
                        'workshop' => 'Workshop',
                        'seminar' => 'Seminar',
                        'pelatihan' => 'Pelatihan',
                        'rapat' => 'Rapat',
                        'lomba' => 'Lomba',
                        'lainnya' => 'Lainnya',
                    ]),
                Filter::make('is_featured')
                    ->label('Hanya yang ditampilkan di utama'),
                Filter::make('is_external')
                    ->label('Hanya kegiatan eksternal'),
                Filter::make('upcoming')
                    ->label('Kegiatan Mendatang')
                    ->query(fn(Builder $query): Builder => $query->where('start_date', '>=', now())),
                Filter::make('past')
                    ->label('Kegiatan Terlaksana')
                    ->query(fn(Builder $query): Builder => $query->where('end_date', '<', now())),
                Filter::make('ongoing')
                    ->label('Sedang Berlangsung')
                    ->query(fn(Builder $query): Builder => $query
                        ->where('start_date', '<=', now())
                        ->where('end_date', '>=', now())),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
                Action::make('sync_external')
                    ->label('Sync')
                    ->icon('heroicon-o-arrow-path')
                    ->visible(fn(Event $record): bool => $record->is_external && !empty($record->external_url))
                    ->action(function (Event $record) {
                        // Implement sync logic from external URL
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    BulkAction::make('mark_featured')
                        ->label('Tandai sebagai Featured')
                        ->icon('heroicon-o-star')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['is_featured' => true]);
                            });
                        }),
                    // ForceDeleteBulkAction::make(),
                    // RestoreBulkAction::make(),
                ]),
            ])->emptyStateActions([
                CreateAction::make()
                    ->label('Tambah Kegiatan')
                    ->icon('heroicon-o-plus')
                    ->button(),
            ])
            ->emptyStateIcon('heroicon-o-bookmark')
            ->emptyStateDescription('Belum ada Kegiatan')
            ->defaultSort('start_date', 'asc');
    }
}
