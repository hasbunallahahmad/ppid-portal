<?php

namespace App\Filament\Resources\Letters\Tables;

use App\Models\Letter;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Grouping\Group;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Actions\ForceDeleteBulkAction;

class LettersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('letter_number')
                    ->label('No. Surat')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('letter_type')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn($state) => match ($state) {
                        'incoming' => 'Masuk',
                        'outgoing' => 'Keluar',
                        default => $state,
                    })
                    ->colors([
                        'success' => 'incoming',
                        'primary' => 'outgoing',
                    ]),
                TextColumn::make('subject')
                    ->label('Perihal')
                    ->searchable()
                    ->limit(40),
                TextColumn::make('sender')
                    ->label('Pengirim')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('recipient')
                    ->label('Penerima')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('letter_date')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('priority')
                    ->label('Prioritas')
                    ->badge()
                    ->formatStateUsing(fn($state) => match ($state) {
                        'low' => 'Rendah',
                        'medium' => 'Sedang',
                        'high' => 'Tinggi',
                        'urgent' => 'Mendesak',
                        default => $state,
                    })
                    ->colors([
                        'gray' => 'low',
                        'warning' => 'medium',
                        'danger' => ['high', 'urgent'],
                    ]),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn($state) => match ($state) {
                        'draft' => 'Draft',
                        'registered' => 'Teregistrasi',
                        'processing' => 'Diproses',
                        'completed' => 'Selesai',
                        'archived' => 'Diarsipkan',
                        default => $state,
                    })
                    ->colors([
                        'gray' => 'draft',
                        'info' => 'registered',
                        'warning' => 'processing',
                        'success' => 'completed',
                        'secondary' => 'archived',
                    ]),
                IconColumn::make('is_overdue')
                    ->label('Terlambat')
                    ->boolean()
                    ->trueIcon('heroicon-o-exclamation-triangle')
                    ->falseIcon('heroicon-o-check-circle')
                    ->trueColor('danger')
                    ->falseColor('success')
                    ->getStateUsing(fn($record) => $record->is_overdue),
            ])
            ->filters([
                SelectFilter::make('letter_type')
                    ->label('Jenis Surat')
                    ->options([
                        'incoming' => 'Masuk',
                        'outgoing' => 'Keluar',
                    ]),
                SelectFilter::make('priority')
                    ->label('Prioritas')
                    ->options([
                        'low' => 'Rendah',
                        'medium' => 'Sedang',
                        'high' => 'Tinggi',
                        'urgent' => 'Mendesak',
                    ]),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'registered' => 'Teregistrasi',
                        'processing' => 'Diproses',
                        'completed' => 'Selesai',
                        'archived' => 'Diarsipkan',
                    ]),
                Filter::make('overdue')
                    ->label('Terlambat Diproses')
                    ->query(fn(Builder $query): Builder => $query->whereHas('dispositions', function ($q) {
                        $q->where('due_date', '<', now())
                            ->where('status', '!=', 'completed');
                    })),
                Filter::make('letter_date')
                    ->label('Tanggal Surat')
                    ->schema([
                        DatePicker::make('from')
                            ->label('Dari'),
                        DatePicker::make('until')
                            ->label('Sampai'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('letter_date', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('letter_date', '<=', $date),
                            );
                    }),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    Action::make('download')
                        ->label('Unduh')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->url(fn(Letter $record): string => asset('storage/' . $record->file_path))
                        ->openUrlInNewTab()
                        ->visible(fn(Letter $record): bool => !empty($record->file_path)),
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
                    BulkAction::make('archive')
                        ->label('Arsipkan')
                        ->icon('heroicon-o-archive-box')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['status' => 'archived']);
                            });
                        }),
                ]),
            ])
            ->defaultSort('letter_date', 'desc')
            ->groups([
                Group::make('letter_type')
                    ->label('Jenis Surat')
                    ->collapsible(),
                Group::make('status')
                    ->label('Status')
                    ->collapsible(),
            ]);
    }
}
