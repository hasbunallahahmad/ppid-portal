<?php

namespace App\Filament\Resources\ProcurementItems\Schemas;

use Filament\Infolists;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class ProcurementItemInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pengadaan')
                    ->schema([
                        Infolists\Components\TextEntry::make('title')
                            ->label('Judul'),
                        Infolists\Components\TextEntry::make('procurement_category')
                            ->label('Kategori')
                            ->formatStateUsing(fn($state) => match ($state) {
                                'barang' => 'Barang',
                                'jasa' => 'Jasa',
                                'konstruksi' => 'Konstruksi',
                                'konsultansi' => 'Konsultansi',
                                default => $state,
                            }),
                        Infolists\Components\TextEntry::make('year')
                            ->label('Tahun'),
                        Infolists\Components\TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn($state) => match ($state) {
                                'completed' => 'success',
                                'ongoing' => 'warning',
                                'announced' => 'info',
                                'cancelled' => 'danger',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn($state) => match ($state) {
                                'planning' => 'Perencanaan',
                                'announced' => 'Diumumkan',
                                'ongoing' => 'Sedang Berjalan',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                                default => $state,
                            }),
                    ])->columns(2),

                Section::make('Anggaran & Realisasi')
                    ->schema([
                        Infolists\Components\TextEntry::make('budget_amount')
                            ->label('Anggaran')
                            ->money('IDR'),
                        Infolists\Components\TextEntry::make('realization_amount')
                            ->label('Realisasi')
                            ->money('IDR'),
                        Infolists\Components\TextEntry::make('percentage')
                            ->label('Persentase Realisasi')
                            ->formatStateUsing(fn($state) => number_format($state, 2) . '%')
                            ->color(fn($state) => $state >= 100 ? 'success' : ($state >= 75 ? 'warning' : 'danger')),
                    ])->columns(3),

                Section::make('Detail')
                    ->schema([
                        Infolists\Components\TextEntry::make('announcement_date')
                            ->label('Tanggal Pengumuman')
                            ->date('d F Y'),
                        Infolists\Components\TextEntry::make('description')
                            ->label('Deskripsi')
                            ->columnSpanFull()
                            ->html(),
                        Infolists\Components\TextEntry::make('pdf_file_path')
                            ->label('Dokumen')
                            ->formatStateUsing(fn($state) => $state ? 'Tersedia' : 'Tidak Tersedia')
                            ->color(fn($state) => $state ? 'success' : 'danger'),
                    ])->columns(2),
            ]);
    }
}
