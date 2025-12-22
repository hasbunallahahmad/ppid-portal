<?php

namespace App\Filament\Resources\PpidPosts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use function Laravel\Prompts\search;

class PpidPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Utama')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Set $set, $state) {
                                $set('slug', Str::slug($state));
                            }),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Select::make('category')
                            ->label('Kategori PPID')
                            ->required()
                            ->options([
                                'berkala' => 'Berkala',
                                'setiap_saat' => 'Setiap Saat',
                                'dikecualikan' => 'Dikecualikan',
                                'serta_merta' => 'Serta Merta',
                            ])
                            ->native(false),
                    ])
                    ->columnSpanFull(),

                Section::make('Konten')
                    ->schema([
                        Textarea::make('excerpt')
                            ->label('Ringkasan')
                            ->rows(3)
                            ->maxLength(255),
                        RichEditor::make('content')
                            ->label('Konten')
                            ->required()
                            ->fileAttachmentsDirectory('ppid-posts')
                            ->floatingToolbars([
                                'paragraph' => [
                                    'bold',
                                    'italic',
                                    'underline',
                                    'strike',
                                    'subscript',
                                    'superscript',
                                ],
                                'heading' => [
                                    'h1',
                                    'h2',
                                    'h3',
                                ],
                                'table' => [
                                    'tableAddColumnBefore',
                                    'tableAddColumnAfter',
                                    'tableDeleteColumn',
                                    'tableAddRowBefore',
                                    'tableAddRowAfter',
                                    'tableDeleteRow',
                                    'tableMergeCells',
                                    'tableSplitCell',
                                    'tableToggleHeaderRow',
                                    'tableToggleHeaderCell',
                                    'tableDelete',
                                ],
                            ])
                            ->toolbarButtons([
                                ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'grid', 'link'],
                                ['h2', 'h3', 'alignStart', 'alignCenter', 'alignEnd'],
                                ['blockquote', 'codeBlock', 'bulletList', 'orderedList'],
                                ['table', 'attachFiles'],
                                ['undo', 'redo'],
                            ])
                            ->columnSpanFull(),
                    ]),
                Section::make('Metadata')
                    ->schema([
                        Select::make('user_id')
                            ->label('Penulis')
                            ->relationship('user', 'name')
                            ->required()
                            ->default(Auth::id())
                            ->searchable()
                            ->preload(),
                        FileUpload::make('attachment_path')
                            ->label('Lampiran')
                            ->downloadable()
                            ->acceptedFileTypes(['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                            ->maxSize(10240)
                            ->downloadable(),
                        DateTimePicker::make('published_at')
                            ->label('Tanggal Publikasi')
                            ->default(now()),
                        Toggle::make('is_published')
                            ->label('Publikasi')
                            ->default(true)
                            ->required(),
                        TextInput::make('views_count')
                            ->label('Jumlah Pengunjung')
                            ->numeric()
                            ->disabled()
                            ->default(0),
                    ]),
            ]);
    }
}
