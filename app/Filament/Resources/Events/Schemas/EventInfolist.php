<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Infolists;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class EventInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Kegiatan')
                    ->schema([
                        Infolists\Components\TextEntry::make('title')
                            ->label('Judul'),
                        Infolists\Components\TextEntry::make('event_type')
                            ->label('Jenis')
                            ->badge()
                            ->color('primary'),
                        Infolists\Components\TextEntry::make('description')
                            ->label('Deskripsi')
                            ->columnSpanFull()
                            ->html(),
                    ])->columns(2),

                Section::make('Waktu & Tempat')
                    ->schema([
                        Infolists\Components\TextEntry::make('start_date')
                            ->label('Mulai')
                            ->dateTime('d F Y H:i'),
                        Infolists\Components\TextEntry::make('end_date')
                            ->label('Selesai')
                            ->dateTime('d F Y H:i'),
                        Infolists\Components\TextEntry::make('location')
                            ->label('Lokasi'),
                        Infolists\Components\TextEntry::make('duration')
                            ->label('Durasi')
                            ->getStateUsing(fn($record) => $record->start_date->diffForHumans($record->end_date, true)),
                    ])->columns(2),

                Section::make('Status')
                    ->schema([
                        Infolists\Components\IconEntry::make('is_featured')
                            ->label('Featured')
                            ->boolean(),
                        Infolists\Components\IconEntry::make('is_external')
                            ->label('Eksternal')
                            ->boolean(),
                        Infolists\Components\TextEntry::make('external_url')
                            ->label('URL Eksternal')
                            ->url(fn($record) => $record->external_url)
                            ->openUrlInNewTab()
                            ->visible(fn($record) => $record->is_external),
                    ])->columns(3),

                Section::make('Kontak')
                    ->schema([
                        Infolists\Components\TextEntry::make('organizer')
                            ->label('Penyelenggara'),
                        Infolists\Components\TextEntry::make('contact_person')
                            ->label('Narahubung'),
                    ])->columns(2),
            ]);
    }
}
