<?php

namespace App\Filament\Resources\UserLandingPages\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;

class UserLandingPageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Dasar')
                    ->description('Informasi utama landing page')
                    ->columns(2)
                    ->schema([
                        Select::make('user_id')
                            ->relationship('user', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->columnSpan(2)
                            ->label('User'),

                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->columnSpan(1)
                            ->label('Judul')
                            ->placeholder('Masukkan judul landing page'),

                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->columnSpan(1)
                            ->label('Slug')
                            ->helperText('URL-friendly identifier (contoh: nama-user-1)')
                            ->placeholder('slug-url-friendly'),

                        RichEditor::make('description')
                            ->label('Deskripsi')
                            ->columnSpanFull()
                            ->placeholder('Tulis deskripsi landing page dengan formatting')
                            ->fileAttachmentsDirectory('landing-pages/attachments')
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
                            ]),
                    ]),

                Section::make('Media')
                    ->description('Upload logo dan banner image')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('logo')
                            ->image()
                            ->directory('landing-pages/logos')
                            ->visibility('public')
                            ->columnSpan(1)
                            ->label('Logo')
                            ->helperText('Ukuran rekomendasi: 200x200px'),

                        FileUpload::make('banner_image')
                            ->image()
                            ->directory('landing-pages/banners')
                            ->visibility('public')
                            ->columnSpan(1)
                            ->label('Banner Image')
                            ->helperText('Ukuran rekomendasi: 1200x400px'),
                    ]),

                Section::make('SEO')
                    ->description('Optimasi untuk search engine')
                    ->columns(2)
                    ->schema([
                        TextInput::make('meta_title')
                            ->maxLength(255)
                            ->columnSpan(2)
                            ->label('Meta Title')
                            ->placeholder('Judul untuk search engine')
                            ->helperText('Maksimal 60 karakter untuk hasil optimal'),

                        Textarea::make('meta_description')
                            ->maxLength(500)
                            ->rows(2)
                            ->columnSpan(2)
                            ->label('Meta Description')
                            ->placeholder('Deskripsi untuk search engine')
                            ->helperText('Maksimal 160 karakter untuk hasil optimal'),

                        TextInput::make('meta_keywords')
                            ->maxLength(255)
                            ->columnSpan(2)
                            ->label('Meta Keywords')
                            ->placeholder('kata, kunci, dipisahkan, koma')
                            ->helperText('Pisahkan dengan koma (contoh: info, publik, pemerintah)'),
                    ]),

                Section::make('Status')
                    ->description('Kontrol publikasi landing page')
                    ->schema([
                        Toggle::make('is_published')
                            ->label('Publikasikan')
                            ->helperText('Aktifkan untuk membuat landing page dapat diakses publik')
                            ->inline()
                            ->default(false),
                    ]),
            ]);
    }
}
