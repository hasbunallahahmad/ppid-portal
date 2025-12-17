<?php

namespace App\Filament\Resources\BudgetTransparencies\Tables;

use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use App\Models\BudgetTransparency;
use Filament\Actions\ActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Grouping\Group;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Select;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;

class BudgetTransparenciesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('program_name')
                    ->label('Program')
                    ->searchable()
                    ->limit(30),
                TextColumn::make('activity_name')
                    ->label('Kegiatan')
                    ->searchable()
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('fiscal_year')
                    ->label('Tahun')
                    ->sortable(),
                TextColumn::make('budget_type')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn($state) => match ($state) {
                        'murni' => 'Murni',
                        'pergeseran' => 'Pergeseran',
                        'perubahan' => 'Perubahan',
                        default => $state,
                    })
                    ->colors([
                        'primary' => 'murni',
                        'warning' => 'pergeseran',
                        'success' => 'perubahan',
                    ]),
                TextColumn::make('budget_code')
                    ->label('Kode')
                    ->searchable(),
                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('allocation_amount')
                    ->label('Alokasi')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('realization_amount')
                    ->label('Realisasi')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('percentage')
                    ->label('Realisasi %')
                    ->formatStateUsing(fn($state) => number_format($state, 2) . '%')
                    ->color(fn($state) => $state >= 100 ? 'success' : ($state >= 75 ? 'warning' : 'danger'))
                    ->sortable(),
                TextColumn::make('quarter')
                    ->label('Triwulan')
                    ->formatStateUsing(fn($state) => $state ? 'TW ' . $state : '-'),
                TextColumn::make('month')
                    ->label('Bulan')
                    ->formatStateUsing(fn($state) => $state ? date('F', mktime(0, 0, 0, $state, 1)) : '-')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('budget_type')
                    ->label('Jenis Anggaran')
                    ->options([
                        'murni' => 'Murni',
                        'pergeseran' => 'Pergeseran',
                        'perubahan' => 'Perubahan',
                    ]),
                Filter::make('fiscal_year')
                    ->label('Tahun Anggaran')
                    ->schema([
                        Select::make('fiscal_year')
                            ->options(
                                BudgetTransparency::select('fiscal_year')
                                    ->distinct()
                                    ->orderBy('fiscal_year', 'desc')
                                    ->pluck('fiscal_year', 'fiscal_year')
                            )
                    ])->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['fiscal_year'],
                            fn(Builder $query, $year): Builder => $query->where('fiscal_year', $year),
                        );
                    }),
                Filter::make('quarter')
                    ->label('Triwulan')
                    ->schema([
                        Select::make('quarter')
                            ->options([
                                1 => 'Triwulan I',
                                2 => 'Triwulan II',
                                3 => 'Triwulan III',
                                4 => 'Triwulan IV',
                            ])
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['quarter'],
                            fn(Builder $query, $quarter): Builder => $query->where('quarter', $quarter),
                        );
                    }),
                Filter::make('budget_category_id')
                    ->label('Kategori')
                    ->schema([
                        Select::make('budget_category_id')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['budget_category_id'],
                            fn(Builder $query, $categoryId): Builder => $query->where('budget_category_id', $categoryId),
                        );
                    }),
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
                ]),
            ])
            ->emptyStateActions([
                CreateAction::make(),
            ])
            ->defaultSort('fiscal_year', 'desc')
            ->groups([
                Group::make('fiscal_year')
                    ->label('Tahun Anggaran')
                    ->collapsible(),
                Group::make('budget_type')
                    ->label('Jenis Anggaran')
                    ->collapsible(),
            ]);
    }
}
