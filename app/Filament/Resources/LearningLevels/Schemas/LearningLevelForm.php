<?php

namespace App\Filament\Resources\LearningLevels\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class LearningLevelForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Jenjang')
                    ->description('Jenjang sekolah (SD, SMP, SMA) berfungsi sebagai pengelompokan audiens, bukan penentu tetap tingkat kesulitan bahasa Inggris.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Kode Jenjang')
                            ->placeholder('SD')
                            ->required()
                            ->maxLength(50)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, Set $set, string $operation): void {
                                if ($operation === 'create' && filled($state)) {
                                    $set('slug', Str::slug($state));
                                }
                            }),
                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->placeholder('sd')
                            ->required()
                            ->maxLength(50)
                            ->unique(ignoreRecord: true),
                        TextInput::make('stage_label')
                            ->label('Nama Lengkap Jenjang')
                            ->placeholder('Sekolah Dasar')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(1)
                            ->required(),
                        Textarea::make('description')
                            ->label('Deskripsi Singkat')
                            ->rows(3)
                            ->columnSpanFull(),
                        Toggle::make('is_published')
                            ->label('Tampilkan untuk Siswa')
                            ->default(true),
                    ]),
            ]);
    }
}
