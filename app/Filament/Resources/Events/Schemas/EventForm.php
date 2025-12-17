<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\DateTimePicker;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('title')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(5)
                            ->columnSpanFull(),
                        Select::make('event_type')
                            ->label('Jenis Kegiatan')
                            ->options([
                                'workshop' => 'Workshop',
                                'seminar' => 'Seminar',
                                'pelatihan' => 'pelatihan',
                                'rapat' => 'Rapat',
                                'lainnya' => 'Lainnya',
                            ])
                            ->searchable()
                            ->preload(),
                    ]),

                Section::make('Waktu dan Tempat')
                    ->schema([
                        DateTimePicker::make('start_date')
                            ->label('Tanggal Mulai')
                            ->required()
                            ->native(false)
                            ->seconds(false)
                            ->displayFormat('d/m/Y H:i'),
                        DateTimePicker::make('end_date')
                            ->label('Tanggal Selesai')
                            ->required()
                            ->native(false)
                            ->seconds(false)
                            ->displayFormat('d/m/Y H:i'),
                        TextInput::make('location')
                            ->label('Lokasi')
                            ->maxLength(255),
                    ]),

                Section::make('Kategori & Status')
                    ->schema([
                        Select::make('categories')
                            ->label('Kategori')
                            ->relationship('categories', 'name')
                            ->multiple()
                            ->preload()
                            ->searchable(),
                        Toggle::make('is_featured')
                            ->label('Tampilkan di Halaman Utama')
                            ->default(false),
                        Toggle::make('is_external')
                            ->label('Kegiatan Eksternal')
                            ->reactive()
                            ->default(false),
                        TextInput::make('external_url')
                            ->label('URL Eksternal')
                            ->url()
                            ->maxLength(500)
                            ->visible(fn(callable $get) => $get('is_external')),
                    ])->columns(2),

                Section::make('Kontak & Penyelenggara')
                    ->schema([
                        TextInput::make('organizer')
                            ->label('Penyelenggara')
                            ->maxLength(255),
                        TextInput::make('contact_person')
                            ->label('Narahubung')
                            ->maxLength(255),
                    ])->columns(2),
            ]);
    }
}
