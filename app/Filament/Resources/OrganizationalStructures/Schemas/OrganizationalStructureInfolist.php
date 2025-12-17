<?php

namespace App\Filament\Resources\OrganizationalStructures\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;

class OrganizationalStructureInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Jabatan')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nama'),
                        TextEntry::make('position')
                            ->label('Jabatan'),
                        TextEntry::make('level')
                            ->label('Level')
                            ->badge()
                            ->color(fn($state) => match ($state) {
                                'kepala_dinas' => 'primary',
                                'sekretaris' => 'success',
                                'kabid' => 'warning',
                                'kasubag' => 'info',
                                'kasi' => 'gray',
                                'staff' => 'secondary',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn($state) => match ($state) {
                                'kepala_dinas' => 'Kepala Dinas',
                                'sekretaris' => 'Sekretaris',
                                'kabid' => 'Kepala Bidang',
                                'kasubag' => 'Kepala Sub Bagian',
                                'kasi' => 'Kepala Seksi',
                                'staff' => 'Staff',
                                default => $state,
                            }),
                        TextEntry::make('parent.position')
                            ->label('Atasan Langsung')
                            ->placeholder('-'),
                        TextEntry::make('order')
                            ->label('Urutan'),
                        IconEntry::make('is_active')
                            ->label('Status')
                            ->boolean(),
                    ])->columns(2),

                Section::make('Struktur Bawahan')
                    ->schema([
                        RepeatableEntry::make('children')
                            ->label('')
                            ->schema([
                                TextEntry::make('name')
                                    ->label('Nama'),
                                TextEntry::make('position')
                                    ->label('Jabatan'),
                                TextEntry::make('level')
                                    ->label('Level')
                                    ->badge(),
                            ])
                            ->columns(3)
                            ->visible(fn($record) => $record->children->isNotEmpty()),
                    ]),
            ]);
    }
}
