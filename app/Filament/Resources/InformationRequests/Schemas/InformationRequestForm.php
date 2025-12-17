<?php

namespace App\Filament\Resources\InformationRequests\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\DateTimePicker;

class InformationRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pemohon')
                    ->schema([
                        TextInput::make('requester_name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('requester_email')
                            ->label('Email')
                            ->required()
                            ->email()
                            ->maxLength(255),
                        TextInput::make('requester_phone')
                            ->label('No. Telepon')
                            ->required()
                            ->tel()
                            ->maxLength(20),
                        TextInput::make('identity_number')
                            ->label('No. KTP/NIK')
                            ->required()
                            ->maxLength(50),
                        Textarea::make('address')
                            ->label('Alamat')
                            ->required()
                            ->rows(2)
                            ->maxLength(500),
                    ])->columns(2),

                Section::make('Informasi yang Diminta')
                    ->schema([
                        Textarea::make('information_needed')
                            ->label('Informasi yang Dibutuhkan')
                            ->required()
                            ->rows(4)
                            ->maxLength(2000),
                        Textarea::make('purpose')
                            ->label('Tujuan Permohonan')
                            ->required()
                            ->rows(3)
                            ->maxLength(1000),
                        Select::make('delivery_method')
                            ->label('Metode Penyampaian')
                            ->required()
                            ->options([
                                'email' => 'Email',
                                'hard_copy' => 'Hard Copy',
                                'online_view' => 'Online View',
                            ])
                            ->native(false),
                    ]),

                Section::make('Proses Permohonan')
                    ->schema([
                        Select::make('status')
                            ->label('Status')
                            ->required()
                            ->options([
                                'pending' => 'Menunggu',
                                'processing' => 'Diproses',
                                'approved' => 'Disetujui',
                                'rejected' => 'Ditolak',
                                'completed' => 'Selesai',
                            ])
                            ->native(false)
                            ->default('pending')
                            ->reactive(),
                        Select::make('assigned_to')
                            ->label('Ditugaskan ke')
                            ->relationship('assignedUser', 'name')
                            ->searchable()
                            ->preload()
                            ->visible(fn(callable $get) => in_array($get('status'), ['processing', 'approved'])),
                        DateTimePicker::make('submitted_at')
                            ->label('Tanggal Pengajuan')
                            ->default(now())
                            ->required(),
                        DateTimePicker::make('processed_at')
                            ->label('Tanggal Diproses')
                            ->visible(fn(callable $get) => in_array($get('status'), ['completed', 'rejected'])),
                    ])->columns(2),

                Section::make('Respon')
                    ->schema([
                        Textarea::make('response')
                            ->label('Respon')
                            ->rows(4)
                            ->maxLength(2000)
                            ->visible(fn(callable $get) => in_array($get('status'), ['completed', 'rejected'])),
                        FileUpload::make('response_file_path')
                            ->label('File Respon')
                            ->directory('ppid-responses')
                            ->acceptedFileTypes(['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                            ->maxSize(5120)
                            ->downloadable()
                            ->visible(fn(callable $get) => in_array($get('status'), ['completed', 'rejected'])),
                    ]),
            ]);
    }
}
