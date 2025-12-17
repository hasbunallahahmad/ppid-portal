<?php

namespace App\Filament\Resources\News\Schemas;

use Illuminate\Support\Str;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Components\Utilities\Set;

class NewsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Berita')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Berita')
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
                        Select::make('source')
                            ->label('Sumber')
                            ->required()
                            ->options([
                                'internal' => 'Internal',
                                'facebook' => 'Facebook',
                                'instagram' => 'Instagram',
                                'twitter' => 'Twitter',
                                'youtube' => 'YouTube',
                            ])
                            ->native(false)
                            ->reactive(),
                        TextInput::make('external_url')
                            ->label('URL Eksternal')
                            ->url()
                            ->maxLength(500)
                            ->visible(fn(callable $get) => $get('source') !== 'internal'),
                        TextInput::make('social_media_id')
                            ->label('ID Media Sosial')
                            ->maxLength(100)
                            ->visible(fn(callable $get) => $get('source') !== 'internal'),
                    ])->columns(2),

                Section::make('Publikasi')
                    ->schema([
                        DateTimePicker::make('published_at')
                            ->label('Tanggal Publikasi')
                            ->default(now())
                            ->native(false)
                            ->displayFormat('d/m/Y H:i'),
                        Toggle::make('is_published')
                            ->label('Publikasikan')
                            ->default(true)
                            ->inline()
                            ->required(),
                        TextInput::make('views_count')
                            ->label('Jumlah Dilihat')
                            ->numeric()
                            ->default(0),
                    ])->columns(3),

                Section::make('Konten')
                    ->schema([
                        FileUpload::make('featured_image')
                            ->label('Gambar Utama')
                            ->image()
                            ->directory('news-images')
                            ->maxSize(2048)
                            ->imagePreviewHeight('100')
                            ->loadingIndicatorPosition('left')
                            ->panelAspectRatio('6:1')
                            ->panelLayout('integrated')
                            ->removeUploadedFileButtonPosition('right')
                            ->uploadButtonPosition('left')
                            ->uploadProgressIndicatorPosition('left'),
                        Textarea::make('excerpt')
                            ->label('Ringkasan')
                            ->rows(3)
                            ->maxLength(500),
                        RichEditor::make('content')
                            ->label('Konten')
                            ->required()
                            ->fileAttachmentsDirectory('news-attachments')
                            ->toolbarButtons([
                                'blockquote',
                                'bold',
                                'bulletList',
                                'codeBlock',
                                'h2',
                                'h3',
                                'italic',
                                'link',
                                'orderedList',
                                'redo',
                                'strike',
                                'undo',
                                'table',
                            ])
                            ->columnSpanFull(),
                    ]),


            ]);
    }
}
