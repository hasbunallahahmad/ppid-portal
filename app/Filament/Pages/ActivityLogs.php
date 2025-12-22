<?php

namespace App\Filament\Pages;

use Filament\Tables\Contracts\HasTable;
use UnitEnum;
use BackedEnum;
use App\Models\User;
use Filament\Pages\Page;
use Filament\Tables\Table;
use App\Models\ActivityLog;
use Filament\Actions\Action;
use Filament\Tables\Filters\Filter;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Schemas\Components\Section;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Concerns\InteractsWithTable;

class ActivityLogs extends Page implements HasTable
{
    use InteractsWithTable;
    protected static ?string $title = 'Log Aktivitas Sistem';
    protected static ?string $navigationLabel = 'Log Aktivitas';
    protected string $view = 'filament.pages.activity-logs';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::BookOpen;
    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan Sistem';


    public static function canAccess(): bool
    {
        return Auth::check() && Auth::user()->role === 'admin';
    }
    protected ?string $tableHeading = null;
    protected ?string $tableDescription = null;
    public function getTable(): Table
    {
        return $this->table(Table::make($this));
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(ActivityLog::query()->with(['causer', 'subject']))
            ->columns([
                TextColumn::make('log_name')
                    ->label('Jenis')
                    ->formatStateUsing(fn($state) => $this->getLogNameFormatted($state))
                    ->badge()
                    ->color(fn($state) => $this->getLogColor($state))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('description')
                    ->label('Aktivitas')
                    ->limit(60)
                    ->searchable()
                    ->tooltip(function (TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 60) {
                            return null;
                        }
                        return $state;
                    }),

                TextColumn::make('causer.name')
                    ->label('Pelaku')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('subject_type')
                    ->label('Objek')
                    ->formatStateUsing(fn($state) => $state ? class_basename($state) : '-')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable()
                    ->description(fn($record) => $record->created_at->diffForHumans()),

                IconColumn::make('has_properties')
                    ->label('Detail')
                    ->getStateUsing(fn($record) => !empty($record->properties))
                    ->boolean()
                    ->trueIcon('heroicon-o-document-text')
                    ->falseIcon('heroicon-o-minus')
                    ->trueColor('info'),
            ])
            ->filters([
                SelectFilter::make('log_name')
                    ->label('Jenis Log')
                    ->options($this->getLogNameOptions())
                    ->searchable(),

                SelectFilter::make('causer_id')
                    ->label('Pelaku')
                    ->options(
                        fn() => Cache::remember('activitylog_users', 3600, function () {
                            return User::whereIn('id', ActivityLog::distinct('causer_id')->pluck('causer_id'))
                                ->pluck('name', 'id')
                                ->toArray();
                        })
                    )
                    ->searchable(),

                Filter::make('date_range')
                    ->label('Rentang Waktu')
                    ->schema([
                        \Filament\Forms\Components\DatePicker::make('from')
                            ->label('Dari'),
                        \Filament\Forms\Components\DatePicker::make('until')
                            ->label('Sampai'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),

                Filter::make('last_24_hours')
                    ->label('24 Jam Terakhir')
                    ->query(fn(Builder $query): Builder => $query->where('created_at', '>=', now()->subDay())),

                Filter::make('last_7_days')
                    ->label('7 Hari Terakhir')
                    ->query(fn(Builder $query): Builder => $query->where('created_at', '>=', now()->subDays(7))),
            ])
            ->recordActions([
                Action::make('view_details')
                    ->label('Detail')
                    ->icon('heroicon-o-eye')
                    ->modalHeading('Detail Log Aktivitas')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->schema(function (ActivityLog $record) {
                        return [
                            Section::make('Informasi Log')
                                ->schema([
                                    \Filament\Forms\Components\TextInput::make('log_name')
                                        ->label('Jenis Log')
                                        ->formatStateUsing(fn() => $this->getLogNameFormatted($record->log_name))
                                        ->disabled(),
                                    \Filament\Forms\Components\Textarea::make('description')
                                        ->label('Deskripsi')
                                        ->rows(3)
                                        ->disabled(),
                                    \Filament\Forms\Components\TextInput::make('created_at')
                                        ->label('Waktu')
                                        ->formatStateUsing(fn() => $record->created_at->format('d F Y H:i:s'))
                                        ->disabled(),
                                ]),

                            Section::make('Pelaku & Objek')
                                ->schema([
                                    \Filament\Forms\Components\TextInput::make('causer')
                                        ->label('Pelaku')
                                        ->formatStateUsing(fn() => $record->causer?->name . ' (' . $record->causer?->email . ')')
                                        ->disabled(),
                                    \Filament\Forms\Components\TextInput::make('subject_type')
                                        ->label('Tipe Objek')
                                        ->formatStateUsing(fn() => $record->subject_type ? class_basename($record->subject_type) : '-')
                                        ->disabled(),
                                    \Filament\Forms\Components\TextInput::make('subject_id')
                                        ->label('ID Objek')
                                        ->disabled(),
                                ])->columns(2),

                            Section::make('Perubahan Data')
                                ->schema([
                                    \Filament\Forms\Components\KeyValue::make('properties')
                                        ->label('')
                                        ->keyLabel('Field')
                                        ->valueLabel('Value')
                                        ->formatStateUsing(function () use ($record) {
                                            $properties = $record->properties ?? [];

                                            if (isset($properties['attributes']) && isset($properties['old'])) {
                                                $changes = [];
                                                foreach ($properties['attributes'] as $key => $newValue) {
                                                    $oldValue = $properties['old'][$key] ?? null;
                                                    if ($oldValue != $newValue) {
                                                        $changes[$key] = [
                                                            'old' => $oldValue,
                                                            'new' => $newValue
                                                        ];
                                                    }
                                                }
                                                return $changes;
                                            }

                                            return $properties;
                                        })
                                        ->disabled(),
                                ]),
                        ];
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->deferLoading()
            ->persistFiltersInSession()
            ->striped();
    }

    protected function getLogNameFormatted(string $logName): string
    {
        $logNames = [
            'default' => 'Umum',
            'users' => 'Manajemen User',
            'ppid_posts' => 'Informasi PPID',
            'procurement' => 'Pengadaan Barang/Jasa',
            'budget' => 'Transparansi Anggaran',
            'news' => 'Berita & Media',
            'information_requests' => 'Permohonan Informasi',
            'letters' => 'Surat Menyurat',
            'events' => 'Agenda Kegiatan',
            'organizational' => 'Struktur Organisasi',
            'whatsapp' => 'Integrasi WhatsApp',
            'accessibility' => 'Aksesibilitas',
            'settings' => 'Pengaturan Sistem',
        ];

        return $logNames[$logName] ?? ucfirst(str_replace('_', ' ', $logName));
    }

    protected function getLogColor(string $logName): string
    {
        $colors = [
            'users' => 'primary',
            'ppid_posts' => 'success',
            'procurement' => 'warning',
            'budget' => 'info',
            'news' => 'pink',
            'information_requests' => 'danger',
            'letters' => 'purple',
            'events' => 'indigo',
            'organizational' => 'gray',
            'whatsapp' => 'teal',
            'accessibility' => 'orange',
            'settings' => 'slate',
        ];

        return $colors[$logName] ?? 'gray';
    }

    protected function getLogNameOptions(): array
    {
        return [
            'users' => 'Manajemen User',
            'ppid_posts' => 'Informasi PPID',
            'procurement' => 'Pengadaan Barang/Jasa',
            'budget' => 'Transparansi Anggaran',
            'news' => 'Berita & Media',
            'information_requests' => 'Permohonan Informasi',
            'letters' => 'Surat Menyurat',
            'events' => 'Agenda Kegiatan',
            'organizational' => 'Struktur Organisasi',
            'whatsapp' => 'Integrasi WhatsApp',
            'accessibility' => 'Aksesibilitas',
            'settings' => 'Pengaturan Sistem',
        ];
    }

    public function getTableRecordsPerPageSelectOptions(): array
    {
        return [10, 25, 50, 100];
    }
}
