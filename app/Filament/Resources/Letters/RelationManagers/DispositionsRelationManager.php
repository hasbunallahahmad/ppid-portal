<?php

namespace App\Filament\Resources\Letters\RelationManagers;

use Filament\Actions\Action;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Select;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Actions\DissociateBulkAction;
use Filament\Resources\RelationManagers\RelationManager;

class DispositionsRelationManager extends RelationManager
{
    protected static string $relationship = 'dispositions';
    protected static ?string $title = 'Disposisi Surat';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('assigned_to')
                    ->label('Disposisi Surat')
                    ->relationship('assignedUser', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Textarea::make('disposition_note')
                    ->label('Catatan Disposisi')
                    ->rows(3)
                    ->maxLength(1000),
                Select::make('status')
                    ->label('Status')
                    ->required()
                    ->options([
                        'pending' => 'Menunggu',
                        'in-progress' => 'Dalam Proses',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ])
                    ->native(false)
                    ->default('pending'),
                DatePicker::make('due_date')
                    ->label('Batas Waktu')
                    ->native(false)
                    ->displayFormat('d/M/Y'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('disposition_note')
            ->columns([
                TextColumn::make('assignedUser.name')
                    ->label('Ditugaskan ke')
                    ->searchable(),
                TextColumn::make('disposition_note')
                    ->label('Instruksi')
                    ->limit(50),
                TextColumn::make('disposition_note')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn($state) => match ($state) {
                        'pending' => 'Menunggu',
                        'in_progress' => 'Diproses',
                        'completed' => 'Selesai',
                        'cancelled' => 'Batal',
                        default => $state,
                    })
                    ->colors([
                        'warning' => 'pending',
                        'info' => 'in_progress',
                        'success' => 'completed',
                        'danger' => 'cancelled',
                    ]),
                TextColumn::make('due_date')
                    ->label('Batas Waktu')
                    ->date('d/m/Y')
                    ->sortable(),
                TextColumn::make('completed_at')
                    ->label('Selesai')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('is_overdue')
                    ->label('Terlambat')
                    ->boolean()
                    ->trueIcon('heroicon-o-exclamation-triangle')
                    ->falseIcon('heroicon-o-check-circle')
                    ->trueColor('danger')
                    ->falseColor('success')
                    ->getStateUsing(fn($record) => $record->is_overdue),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
                AssociateAction::make(),

            ])
            ->recordActions([
                EditAction::make(),
                DissociateAction::make(),
                DeleteAction::make(),
                Action::make('complete')
                    ->label('Selesaikan')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn($record) => $record->status !== 'completed')
                    ->action(function ($record) {
                        $record->markAsCompleted();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DissociateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
