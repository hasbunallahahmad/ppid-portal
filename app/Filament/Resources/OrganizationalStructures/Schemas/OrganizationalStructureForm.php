<?php

namespace App\Filament\Resources\OrganizationalStructures\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

class OrganizationalStructureForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Jabatan')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('position')
                            ->label('Jabatan')
                            ->required()
                            ->maxLength(255),
                        Select::make('level')
                            ->label('Level Jabatan')
                            ->required()
                            ->options([
                                'kepala_dinas' => 'Kepala Dinas',
                                'sekretaris' => 'Sekretaris',
                                'kabid' => 'Kepala Bidang',
                                'kasubag' => 'Kepala Sub Bagian',
                                'kasi' => 'Kepala Seksi',
                                'staff' => 'Staff',
                            ])
                            ->native(false),
                        Select::make('parent_id')
                            ->label('Atasan Langsung')
                            ->relationship('parent', 'position')
                            ->searchable()
                            ->preload()
                            ->helperText('Kosongkan jika ini adalah posisi tertinggi (Kepala Dinas)'),
                        TextInput::make('order')
                            ->label('Urutan')
                            ->numeric()
                            ->default(0)
                            ->helperText('Urutan tampil dalam struktur'),
                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true)
                            ->required(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
