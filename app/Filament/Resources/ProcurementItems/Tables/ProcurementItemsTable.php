<?php

namespace App\Filament\Resources\ProcurementItems\Tables;

use Filament\Tables\Table;
use Filament\Actions\Action;
use App\Models\ProcurementItem;
use Filament\Actions\BulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\ActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Filters\Filter;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Select;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;

class ProcurementItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Judul Pengadaan')
                    ->searchable()
                    ->limit(40)
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 40) {
                            return null;
                        }
                        return $state;
                    }),
                TextColumn::make('procurement_category')
                    ->label('Kategori Pengadaan')
                    ->badge()
                    ->formatStateUsing(fn($state) => match ($state) {
                        'barang' => 'Barang',
                        'jasa' => 'Jasa',
                        'konstruksi' => 'Konstruksi',
                        'konsultansi' => 'Konsultansi',
                        default => $state,
                    })
                    ->colors([
                        'primary' => 'barang',
                        'success' => 'jasa',
                        'warning' => 'konstruksi',
                        'info' => 'konsultansi',
                    ]),
                TextColumn::make('year')
                    ->label('Tahun Pengadaan')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status Pengadaan')
                    ->formatStateUsing(fn($state) => match ($state) {
                        'planning' => 'Perencanaan',
                        'announced' => 'Diumumkan',
                        'ongoing' => 'Berjalan',
                        'completed' => 'Selesai',
                        'cancelled' => 'Batal',
                        default => $state,
                    })
                    ->colors([
                        'gray' => 'planning',
                        'info' => 'announced',
                        'warning' => 'ongoing',
                        'success' => 'completed',
                        'danger' => 'cancelled',
                    ]),
                TextColumn::make('budget_amount')
                    ->label('Anggaran')
                    ->money('idr')
                    ->sortable(),
                TextColumn::make('realization_amount')
                    ->label('Realisasi')
                    ->money('idr')
                    ->sortable(),
                TextColumn::make('percentage')
                    ->label('Realisasi %')
                    ->formatStateUsing(fn($state) => number_format($state, 2) . '%')
                    ->sortable(),
                TextColumn::make('announcement_date')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                // TrashedFilter::make(),
                SelectFilter::make('procurement_category')
                    ->label('Kategori')
                    ->options([
                        'barang' => 'Barang',
                        'jasa' => 'Jasa',
                        'konstruksi' => 'Konstruksi',
                        'konsultansi' => 'Konsultansi',
                    ]),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'planning' => 'Perencanaan',
                        'announced' => 'Diumumkan',
                        'ongoing' => 'Sedang Berjalan',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ]),
                Filter::make('year')
                    ->label('Tahun')
                    ->schema([
                        Select::make('year')
                            ->options(
                                ProcurementItem::select('year')
                                    ->distinct()
                                    ->orderBy('year', 'desc')
                                    ->pluck('year', 'year')
                            )
                    ])->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['year'],
                            fn(Builder $query, $year): Builder => $query->where('year', $year),
                        );
                    }),
            ])
            ->recordActions([
                ActionGroup::make([
                    EditAction::make(),
                    ViewAction::make(),
                    Action::make('download')
                        ->label('PDF')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->url(fn(ProcurementItem $record): string => asset('storage/' . $record->pdf_file_path))
                        ->openUrlInNewTab()
                        ->visible(fn(ProcurementItem $record): bool => !empty($record->pdf_file_path)),
                    DeleteAction::make(),
                ])
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    BulkAction::make('mark_completed')
                        ->label('Tandai Selesai')
                        ->icon('heroicon-o-check-circle')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['status' => 'completed']);
                            });
                        }),
                    // ForceDeleteBulkAction::make(),
                    // RestoreBulkAction::make(),
                ]),
            ])->emptyStateActions([
                CreateAction::make(),
            ])
            ->defaultSort('announcement_date', 'desc');
    }
}
