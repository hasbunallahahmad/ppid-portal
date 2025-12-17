<?php

namespace App\Filament\Resources\InformationRequests\Tables;

use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use App\Models\InformationRequest;
use Filament\Actions\DeleteAction;
use Filament\Tables\Filters\Filter;
use Illuminate\Support\Facades\Auth;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Select;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;

class InformationRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('request_number')
                    ->label('No. Permohonan')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Nomor permohonan disalin'),
                TextColumn::make('requester_name')
                    ->label('Nama Pemohon')
                    ->searchable(),
                TextColumn::make('requester_email')
                    ->label('Email')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('requester_phone')
                    ->label('Telepon')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn($state) => match ($state) {
                        'pending' => 'Menunggu',
                        'processing' => 'Diproses',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                        'completed' => 'Selesai',
                        default => $state,
                    })
                    ->colors([
                        'warning' => 'pending',
                        'info' => 'processing',
                        'success' => ['approved', 'completed'],
                        'danger' => 'rejected',
                    ]),
                TextColumn::make('delivery_method')
                    ->label('Metode')
                    ->formatStateUsing(fn($state) => match ($state) {
                        'email' => 'Email',
                        'hard_copy' => 'Hard Copy',
                        'online_view' => 'Online',
                        default => $state,
                    })
                    ->badge()
                    ->color('gray'),
                TextColumn::make('assignedUser.name')
                    ->label('Penanggung Jawab')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('submitted_at')
                    ->label('Diajukan')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('processed_at')
                    ->label('Diproses')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('processing_time')
                    ->label('Lama Proses')
                    ->formatStateUsing(fn($state) => $state ? $state . ' hari' : '-')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Menunggu',
                        'processing' => 'Diproses',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                        'completed' => 'Selesai',
                    ]),
                SelectFilter::make('delivery_method')
                    ->label('Metode Penyampaian')
                    ->options([
                        'email' => 'Email',
                        'hard_copy' => 'Hard Copy',
                        'online_view' => 'Online View',
                    ]),
                Filter::make('assigned_to')
                    ->label('Penanggung Jawab')
                    ->schema([
                        Select::make('assigned_to')
                            ->relationship('assignedUser', 'name')
                            ->searchable()
                            ->preload()
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['assigned_to'],
                            fn(Builder $query, $assignedTo): Builder => $query->where('assigned_to', $assignedTo),
                        );
                    }),
                Filter::make('submitted_at')
                    ->label('Tanggal Pengajuan')
                    ->schema([
                        DatePicker::make('submitted_from')
                            ->label('Dari'),
                        DatePicker::make('submitted_until')
                            ->label('Sampai'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['submitted_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('submitted_at', '>=', $date),
                            )
                            ->when(
                                $data['submitted_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('submitted_at', '<=', $date),
                            );
                    }),
            ])

            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('process')
                    ->label('Proses')
                    ->icon('heroicon-o-cog-6-tooth')
                    ->color('warning')
                    ->visible(fn(InformationRequest $record): bool => $record->status === 'pending')
                    ->action(function (InformationRequest $record) {
                        $record->update([
                            'status' => 'processing',
                            'assigned_to' => Auth::id(),
                        ]);
                    }),
                Action::make('complete')
                    ->label('Selesaikan')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn(InformationRequest $record): bool => $record->status === 'processing' || $record->status === 'approved')
                    ->schema([
                        Textarea::make('response')
                            ->label('Respon')
                            ->required(),
                        FileUpload::make('response_file_path')
                            ->label('Lampiran')
                            ->directory('ppid-responses'),
                    ])
                    ->action(function (InformationRequest $record, array $data) {
                        $record->update([
                            'status' => 'completed',
                            'response' => $data['response'],
                            'response_file_path' => $data['response_file_path'],
                            'processed_at' => now(),
                        ]);
                    }),
                DeleteAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('assign_to_me')
                        ->label('Tetapkan ke Saya')
                        ->icon('heroicon-o-user')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update([
                                    'status' => 'processing',
                                    'assigned_to' => Auth::id(),
                                ]);
                            });
                        }),
                ]),
            ])
            ->defaultSort('submitted_at', 'desc');
    }
}
