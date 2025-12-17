<?php

namespace App\Filament\Resources\OrganizationalStructures\Tables;

use Filament\Tables\Table;
use Filament\Actions\BulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\ActionGroup;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Grouping\Group;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;

class OrganizationalStructuresTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable(),
                TextColumn::make('position')
                    ->label('Jabatan')
                    ->searchable(),
                TextColumn::make('level')
                    ->label('Level')
                    ->badge()
                    ->formatStateUsing(fn($state) => match ($state) {
                        'kepala_dinas' => 'Kepala Dinas',
                        'sekretaris' => 'Sekretaris',
                        'kabid' => 'Kepala Bidang',
                        'kasubag' => 'Kepala Sub Bagian',
                        'kasi' => 'Kepala Seksi',
                        'staff' => 'Staff',
                        default => $state,
                    })
                    ->colors([
                        'primary' => 'kepala_dinas',
                        'success' => 'sekretaris',
                        'warning' => 'kabid',
                        'info' => 'kasubag',
                        'gray' => 'kasi',
                        'secondary' => 'staff',
                    ]),
                TextColumn::make('parent.position')
                    ->label('Atasan')
                    ->formatStateUsing(fn($state) => $state ?? '-')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('order')
                    ->label('Urutan')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean()
                    ->tooltip(function (IconColumn $column): ?string {
                        return $column->getState() ? 'Aktif' : 'Tidak Aktif';
                    })
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
                TextColumn::make('children_count')
                    ->label('Bawahan')
                    ->counts('children')
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('level')
                    ->label('Level Jabatan')
                    ->options([
                        'kepala_dinas' => 'Kepala Dinas',
                        'sekretaris' => 'Sekretaris',
                        'kabid' => 'Kepala Bidang',
                        'kasubag' => 'Kepala Sub Bagian',
                        'kasi' => 'Kepala Seksi',
                        'staff' => 'Staff',
                    ]),
                Filter::make('is_active')
                    ->label('Hanya yang aktif'),
                Filter::make('has_parent')
                    ->label('Memiliki atasan')
                    ->query(fn(Builder $query): Builder => $query->whereNotNull('parent_id')),
                Filter::make('no_parent')
                    ->label('Tanpa atasan (Top Level)')
                    ->query(fn(Builder $query): Builder => $query->whereNull('parent_id')),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    DeleteAction::make(),
                ])
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    BulkAction::make('is_active')
                        ->label('Aktifkan')
                        ->icon('heroicon-o-check-circle')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['is_active' => true]);
                            });
                        }),
                    BulkAction::make('deactivate')
                        ->label('Nonaktifkan')
                        ->icon('heroicon-o-x-circle')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['is_active' => false]);
                            });
                        }),
                ]),
            ])
            ->defaultSort('order')
            ->reorderable('order')
            ->groups([
                Group::make('level')
                    ->label('Level Jabatan')
                    ->collapsible(),
                Group::make('parent.position')
                    ->label('Atasan')
                    ->collapsible(),
            ]);
    }
}
