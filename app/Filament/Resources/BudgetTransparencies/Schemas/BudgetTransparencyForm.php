<?php

namespace App\Filament\Resources\BudgetTransparencies\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

class BudgetTransparencyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identifikasi Anggaran')
                    ->schema([
                        TextInput::make('fiscal_year')
                            ->label('Tahun Anggaran')
                            ->required()
                            ->numeric()
                            ->minValue(2000)
                            ->maxValue(2100)
                            ->default(date('Y')),
                        Select::make('budget_type')
                            ->label('Jenis Anggaran')
                            ->required()
                            ->options([
                                'murni' => 'Murni',
                                'pergeseran' => 'Pergeseran',
                                'perubahan' => 'Perubahan',
                            ])
                            ->native(false),
                        Select::make('budget_category_id')
                            ->label('Kategori Anggaran')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('code')
                                    ->label('Kode')
                                    ->required()
                                    ->maxLength(20),
                                TextInput::make('name')
                                    ->label('Nama Kategori')
                                    ->required()
                                    ->maxLength(255),
                                Select::make('type')
                                    ->label('Jenis')
                                    ->options([
                                        'pendapatan' => 'Pendapatan',
                                        'belanja' => 'Belanja',
                                        'pembiayaan' => 'Pembiayaan',
                                    ])
                                    ->required(),
                            ]),
                        TextInput::make('budget_code')
                            ->label('Kode Anggaran')
                            ->required()
                            ->maxLength(50)
                            ->placeholder('Contoh: 5.1.01.01.01'),
                    ])->columns(2),

                Section::make('Program & Kegiatan')
                    ->schema([
                        TextInput::make('program_name')
                            ->label('Nama Program')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('activity_name')
                            ->label('Nama Kegiatan')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),

                Section::make('Anggaran & Realisasi')
                    ->schema([
                        TextInput::make('allocation_amount')
                            ->label('Alokasi Anggaran')
                            ->required()
                            ->numeric()
                            ->prefix('Rp')
                            ->mask('999.999.999.999')
                            ->placeholder('0'),
                        TextInput::make('realization_amount')
                            ->label('Realisasi Anggaran')
                            ->numeric()
                            ->prefix('Rp')
                            ->mask('999.999.999.999')
                            ->placeholder('0'),
                        TextInput::make('percentage')
                            ->label('Persentase Realisasi')
                            ->numeric()
                            ->suffix('%')
                            ->readOnly()
                            ->dehydrated(false)
                            ->default(0)
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('Periode')
                    ->schema([
                        Select::make('quarter')
                            ->label('Triwulan')
                            ->options([
                                1 => 'Triwulan I',
                                2 => 'Triwulan II',
                                3 => 'Triwulan III',
                                4 => 'Triwulan IV',
                            ])
                            ->native(false),
                        Select::make('month')
                            ->label('Bulan')
                            ->options([
                                1 => 'Januari',
                                2 => 'Februari',
                                3 => 'Maret',
                                4 => 'April',
                                5 => 'Mei',
                                6 => 'Juni',
                                7 => 'Juli',
                                8 => 'Agustus',
                                9 => 'September',
                                10 => 'Oktober',
                                11 => 'November',
                                12 => 'Desember',
                            ])
                            ->native(false),
                    ])->columns(2),
            ]);
    }
}
