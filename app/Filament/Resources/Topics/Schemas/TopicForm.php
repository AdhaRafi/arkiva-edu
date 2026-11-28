<?php

namespace App\Filament\Resources\Topics\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Unique;

class TopicForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Topik')
                    ->columns(2)
                    ->schema([
                        Select::make('learning_level_id')
                            ->label('Jenjang Sekolah')
                            ->relationship('learningLevel', 'name')
                            ->preload()
                            ->required(),
                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(1)
                            ->required(),
                        TextInput::make('title')
                            ->label('Judul Topik')
                            ->placeholder('Percakapan Sehari-hari di Sekolah')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, Set $set, string $operation): void {
                                if ($operation === 'create' && filled($state)) {
                                    $set('slug', Str::slug($state));
                                }
                            }),
                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->placeholder('percakapan-sehari-hari-di-sekolah')
                            ->required()
                            ->maxLength(255)
                            ->unique(
                                ignoreRecord: true,
                                modifyRuleUsing: fn (Unique $rule, Get $get) => $rule->where('learning_level_id', $get('learning_level_id')),
                            ),
                        Textarea::make('description')
                            ->label('Deskripsi Topik')
                            ->rows(3)
                            ->columnSpanFull(),
                        Toggle::make('is_published')
                            ->label('Tampilkan untuk Siswa')
                            ->default(true),
                    ]),
            ]);
    }
}
