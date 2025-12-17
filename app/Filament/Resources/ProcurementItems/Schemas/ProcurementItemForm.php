<?php

namespace App\Filament\Resources\ProcurementItems\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

class ProcurementItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pengadaan')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Pengadaan')
                            ->required()
                            ->maxLength(255),
                        Select::make('procurement_category')
                            ->label('Kategori Pengadaan')
                            ->required()
                            ->options([
                                'barang' => 'Barang',
                                'jasa' => 'Jasa',
                                'konstruksi' => 'Konstruksi',
                                'konsultansi' => 'Konsultansi',
                            ])
                            ->native(false),
                        TextInput::make('year')
                            ->label('Tahun Pengadaan')
                            ->required()
                            ->numeric()
                            ->minValue(2000)
                            ->maxValue(2100)
                            ->default(date('Y')),
                        Select::make('status')
                            ->label('Status Pengadaan')
                            ->required()
                            ->options([
                                'planning' => 'Planning',
                                'announced' => 'Announced',
                                'ongoing' => 'Ongoing',
                                'completed' => 'Completed',
                                'cancelled' => 'Cancelled',
                            ])
                            ->native(false)
                            ->default('planning'),
                    ])
                    ->columns(2),
                Section::make('Anggaran dan Realisasi')
                    ->schema([
                        TextInput::make('budget_amount')
                            ->label('Anggaran')
                            ->required()
                            ->numeric()
                            ->prefix('Rp')
                            ->mask('999.999.999.999')
                            ->placeholder('0'),
                        TextInput::make('realization_amount')
                            ->label('Realisasi')
                            ->numeric()
                            ->prefix('Rp')
                            ->mask('999.999.999.999')
                            ->placeholder('0'),
                        TextInput::make('percentage')
                            ->label('Persentase')
                            ->numeric()
                            ->suffix('%')
                            ->readOnly()
                            ->dehydrated(false)
                            ->default(0),
                    ])->columns(3),

                Section::make('Dokumen dan Tanggal')
                    ->schema([
                        FileUpload::make('pdf_file_path')
                            ->label('Dokumen Pengadaan')
                            ->directory('procurement-documents')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(5120)
                            ->downloadable()
                            ->openable(),
                        DatePicker::make('announcement_date')
                            ->label('Tanggal Pengumuman')
                            ->native(false)
                            ->displayFormat('d/M/Y'),
                        Textarea::make('description')
                            ->label('Deskripsi Pengadaan')
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull(),
                    ])->columns(1),
            ]);
    }
}
