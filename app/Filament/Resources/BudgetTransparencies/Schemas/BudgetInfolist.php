<?php

namespace App\Filament\Resources\Budgets\Schemas;

use Filament\Infolists;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class BudgetInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identifikasi')
                    ->schema([
                        Infolists\Components\TextEntry::make('fiscal_year')
                            ->label('Tahun Anggaran'),
                        Infolists\Components\TextEntry::make('budget_type')
                            ->label('Jenis')
                            ->badge()
                            ->color(fn($state) => match ($state) {
                                'murni' => 'primary',
                                'pergeseran' => 'warning',
                                'perubahan' => 'success',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn($state) => match ($state) {
                                'murni' => 'Anggaran Murni',
                                'pergeseran' => 'Pergeseran Anggaran',
                                'perubahan' => 'Perubahan Anggaran',
                                default => $state,
                            }),
                        Infolists\Components\TextEntry::make('budget_code')
                            ->label('Kode Anggaran'),
                        Infolists\Components\TextEntry::make('category.name')
                            ->label('Kategori'),
                    ])->columns(2),

                Section::make('Program & Kegiatan')
                    ->schema([
                        Infolists\Components\TextEntry::make('program_name')
                            ->label('Program'),
                        Infolists\Components\TextEntry::make('activity_name')
                            ->label('Kegiatan'),
                        Infolists\Components\TextEntry::make('description')
                            ->label('Deskripsi')
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('Anggaran & Realisasi')
                    ->schema([
                        Infolists\Components\TextEntry::make('allocation_amount')
                            ->label('Alokasi')
                            ->money('IDR'),
                        Infolists\Components\TextEntry::make('realization_amount')
                            ->label('Realisasi')
                            ->money('IDR'),
                        Infolists\Components\TextEntry::make('percentage')
                            ->label('Realisasi %')
                            ->formatStateUsing(fn($state) => number_format($state, 2) . '%')
                            ->color(fn($state) => $state >= 100 ? 'success' : ($state >= 75 ? 'warning' : 'danger'))
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('Periode')
                    ->schema([
                        Infolists\Components\TextEntry::make('quarter')
                            ->label('Triwulan')
                            ->formatStateUsing(fn($state) => $state ? 'Triwulan ' . $state : '-'),
                        Infolists\Components\TextEntry::make('month')
                            ->label('Bulan')
                            ->formatStateUsing(fn($state) => $state ? date('F', mktime(0, 0, 0, $state, 1)) : '-'),
                    ])->columns(2),
            ]);
    }
}
