<?php

namespace App\Filament\Resources\ProcurementItems\RelationManagers;

use Filament\Tables\Table;
use Filament\Actions\Action;

use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Actions\DissociateBulkAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Support\Icons\Heroicon;

class DetailsRelationManager extends RelationManager
{
    protected static string $relationship = 'details';
    protected static ?string $title = 'Detail Barang/Jasa';
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Repeater::make('details')
                    ->label('')
                    ->schema([
                        TextInput::make('item_name')
                            ->label('Nama Barang/Jasa')
                            ->required()
                            ->columnSpan(2),
                        Textarea::make('specification')
                            ->label('Spesifikasi')
                            ->rows(2)
                            ->columnSpan(2),
                        TextInput::make('quantity')
                            ->label('Jumlah')
                            ->numeric()
                            ->required()
                            ->default(1),
                        TextInput::make('unit')
                            ->label('Satuan')
                            ->required()
                            ->default('buah'),
                        TextInput::make('unit_price')
                            ->label('Harga Satuan')
                            ->numeric()
                            ->prefix('Rp')
                            ->required()
                            ->mask('999.999.999.999'),
                        TextInput::make('total_price')
                            ->label('Total Harga')
                            ->numeric()
                            ->prefix('Rp')
                            ->readOnly()
                            ->dehydrated(false)
                            ->default(0),
                        TextInput::make('vendor_name')
                            ->label('Nama Vendor')
                            ->columnSpan(2),
                    ])
                    ->columnWidths([
                        'quantity' => '100px',
                        'unit' => '100px',
                        'unit_price' => '150px',
                        'total_price' => '150px',
                    ])
                    ->defaultItems(1)
                    ->emptyLabel('Belum ada detail pengadaan')
                    ->addActionLabel('Tambah Item')
                    ->reorderable()
                    ->cloneable()
                    ->collapsible()
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('item_name')
            ->columns([
                TextColumn::make('item_name')
                    ->label('Nama Barang/Jasa')
                    ->searchable(),
                TextColumn::make('specification')
                    ->label('Spesifikasi')
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('quantity')
                    ->label('Jumlah')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('unit')
                    ->label('Satuan'),
                TextColumn::make('unit_price')
                    ->label('Harga Satuan')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('total_price')
                    ->label('Total Harga')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('vendor_name')
                    ->label('Vendor')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah Item'),
                // AssociateAction::make(),
                Action::make('import_excel')
                    ->label('Import Excel')
                    ->icon(Heroicon::DocumentPlus)
                    ->schema([
                        FileUpload::make('file')
                            ->label('File Excel')
                            ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])
                            ->required(),
                    ])
                    ->action(function (array $data): void {
                        // Implement import logic
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                DissociateAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DissociateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
