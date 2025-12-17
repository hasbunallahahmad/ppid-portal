<?php

namespace App\Filament\Resources\Letters\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;

class LetterInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas Surat')
                    ->schema([
                        TextEntry::make('letter_number')
                            ->label('Nomor Surat')
                            ->badge()
                            ->color('primary'),
                        TextEntry::make('letter_type')
                            ->label('Jenis')
                            ->badge()
                            ->color(fn($state) => $state === 'incoming' ? 'success' : 'primary')
                            ->formatStateUsing(fn($state) => $state === 'incoming' ? 'Surat Masuk' : 'Surat Keluar'),
                        TextEntry::make('subject')
                            ->label('Perihal'),
                        TextEntry::make('sender')
                            ->label('Pengirim')
                            ->visible(fn($record) => $record->letter_type === 'incoming'),
                        TextEntry::make('recipient')
                            ->label('Penerima')
                            ->visible(fn($record) => $record->letter_type === 'outgoing'),
                    ])->columns(2),

                Section::make('Tanggal & Status')
                    ->schema([
                        TextEntry::make('letter_date')
                            ->label('Tanggal Surat')
                            ->date('d F Y'),
                        TextEntry::make('received_date')
                            ->label('Diterima')
                            ->date('d F Y')
                            ->visible(fn($record) => $record->letter_type === 'incoming'),
                        TextEntry::make('priority')
                            ->label('Prioritas')
                            ->badge()
                            ->color(fn($state) => match ($state) {
                                'urgent' => 'danger',
                                'high' => 'warning',
                                'medium' => 'info',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn($state) => match ($state) {
                                'low' => 'Rendah',
                                'medium' => 'Sedang',
                                'high' => 'Tinggi',
                                'urgent' => 'Sangat Mendesak',
                                default => $state,
                            }),
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn($state) => match ($state) {
                                'completed' => 'success',
                                'processing' => 'warning',
                                'registered' => 'info',
                                'archived' => 'secondary',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn($state) => match ($state) {
                                'draft' => 'Draft',
                                'registered' => 'Teregistrasi',
                                'processing' => 'Diproses',
                                'completed' => 'Selesai',
                                'archived' => 'Diarsipkan',
                                default => $state,
                            }),
                    ])->columns(2),

                Section::make('Dokumen & Catatan')
                    ->schema([
                        TextEntry::make('file_path')
                            ->label('File')
                            ->formatStateUsing(fn($state) => $state ? 'Tersedia' : 'Tidak ada')
                            ->color(fn($state) => $state ? 'success' : 'danger'),
                        TextEntry::make('notes')
                            ->label('Catatan')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
