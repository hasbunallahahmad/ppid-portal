<?php

namespace App\Filament\Resources\Letters\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;

class LetterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas Surat')
                    ->schema([
                        TextInput::make('letter_number')
                            ->label('Nomor Surat')
                            ->required()
                            ->maxLength(100)
                            ->unique(ignoreRecord: true),
                        Select::make('letter_type')
                            ->label('Jenis Surat')
                            ->required()
                            ->options([
                                'incoming' => 'Surat Masuk',
                                'outgoing' => 'Surat Keluar',
                            ])
                            ->native(false)
                            ->reactive(),
                        TextInput::make('subject')
                            ->label('Perihal')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('sender')
                            ->label('Pengirim')
                            ->required()
                            ->maxLength(255)
                            ->visible(fn(callable $get) => $get('letter_type') === 'incoming'),
                        TextInput::make('recipient')
                            ->label('Penerima')
                            ->required()
                            ->maxLength(255)
                            ->visible(fn(callable $get) => $get('letter_type') === 'outgoing'),
                    ])->columns(2),

                Section::make('Tanggal & Prioritas')
                    ->schema([
                        DatePicker::make('letter_date')
                            ->label('Tanggal Surat')
                            ->required()
                            ->native(false)
                            ->displayFormat('d/m/Y'),
                        DatePicker::make('received_date')
                            ->label('Tanggal Diterima')
                            ->native(false)
                            ->displayFormat('d/m/Y')
                            ->visible(fn(callable $get) => $get('letter_type') === 'incoming'),
                        Select::make('priority')
                            ->label('Prioritas')
                            ->required()
                            ->options([
                                'low' => 'Rendah',
                                'medium' => 'Sedang',
                                'high' => 'Tinggi',
                                'urgent' => 'Sangat Mendesak',
                            ])
                            ->native(false)
                            ->default('medium'),
                        Select::make('status')
                            ->label('Status')
                            ->required()
                            ->options([
                                'draft' => 'Draft',
                                'registered' => 'Teregistrasi',
                                'processing' => 'Diproses',
                                'completed' => 'Selesai',
                                'archived' => 'Diarsipkan',
                            ])
                            ->native(false)
                            ->default('draft'),
                    ])->columns(2),

                Section::make('Dokumen & Catatan')
                    ->schema([
                        FileUpload::make('file_path')
                            ->label('File Surat')
                            ->directory('letters')
                            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                            ->maxSize(5120)
                            ->downloadable()
                            ->openable(),
                        Textarea::make('notes')
                            ->label('Catatan')
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
