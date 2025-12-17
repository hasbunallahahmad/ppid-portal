<?php

namespace App\Filament\Resources\InformationRequests\Schemas;

use Filament\Infolists;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class InformationRequestInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pemohon')
                    ->schema([
                        Infolists\Components\TextEntry::make('requester_name')
                            ->label('Nama'),
                        Infolists\Components\TextEntry::make('requester_email')
                            ->label('Email'),
                        Infolists\Components\TextEntry::make('requester_phone')
                            ->label('Telepon'),
                        Infolists\Components\TextEntry::make('identity_number')
                            ->label('No. KTP/NIK'),
                        Infolists\Components\TextEntry::make('address')
                            ->label('Alamat')
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('Detail Permohonan')
                    ->schema([
                        Infolists\Components\TextEntry::make('request_number')
                            ->label('No. Permohonan')
                            ->badge()
                            ->color('primary'),
                        Infolists\Components\TextEntry::make('information_needed')
                            ->label('Informasi yang Dibutuhkan')
                            ->columnSpanFull(),
                        Infolists\Components\TextEntry::make('purpose')
                            ->label('Tujuan')
                            ->columnSpanFull(),
                        Infolists\Components\TextEntry::make('delivery_method')
                            ->label('Metode Penyampaian')
                            ->badge(),
                    ]),

                Section::make('Status Permohonan')
                    ->schema([
                        Infolists\Components\TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn($state) => match ($state) {
                                'pending' => 'warning',
                                'processing' => 'info',
                                'approved', 'completed' => 'success',
                                'rejected' => 'danger',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn($state) => match ($state) {
                                'pending' => 'Menunggu',
                                'processing' => 'Diproses',
                                'approved' => 'Disetujui',
                                'rejected' => 'Ditolak',
                                'completed' => 'Selesai',
                                default => $state,
                            }),
                        Infolists\Components\TextEntry::make('assignedUser.name')
                            ->label('Penanggung Jawab'),
                        Infolists\Components\TextEntry::make('submitted_at')
                            ->label('Diajukan')
                            ->dateTime('d F Y H:i'),
                        Infolists\Components\TextEntry::make('processed_at')
                            ->label('Diproses')
                            ->dateTime('d F Y H:i'),
                        Infolists\Components\TextEntry::make('processing_time')
                            ->label('Lama Proses')
                            ->formatStateUsing(fn($state) => $state ? $state . ' hari' : 'Masih diproses'),
                    ])->columns(2),

                Section::make('Respon')
                    ->schema([
                        Infolists\Components\TextEntry::make('response')
                            ->label('Respon')
                            ->columnSpanFull()
                            ->html()
                            ->visible(fn($record) => in_array($record->status, ['completed', 'rejected'])),
                        Infolists\Components\TextEntry::make('response_file_path')
                            ->label('File Respon')
                            ->formatStateUsing(fn($state) => $state ? 'Tersedia' : 'Tidak ada file')
                            ->color(fn($state) => $state ? 'success' : 'gray')
                            ->visible(fn($record) => in_array($record->status, ['completed', 'rejected'])),
                    ]),
            ]);
    }
}
