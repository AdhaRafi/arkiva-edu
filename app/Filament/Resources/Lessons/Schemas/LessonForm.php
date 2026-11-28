<?php

namespace App\Filament\Resources\Lessons\Schemas;

use App\Models\Lesson;
use App\Models\Topic;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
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

class LessonForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pelajaran')
                    ->columns(2)
                    ->schema([
                        Select::make('topic_id')
                            ->label('Topik')
                            ->options(fn (): array => Topic::with('learningLevel')
                                ->orderBy('learning_level_id')
                                ->orderBy('sort_order')
                                ->get()
                                ->mapWithKeys(fn (Topic $topic): array => [
                                    $topic->id => ($topic->learningLevel?->name ?? '-').' - '.$topic->title,
                                ])
                                ->all())
                            ->searchable()
                            ->required(),
                        TextInput::make('difficulty')
                            ->label('Tingkat Kesulitan Bahasa')
                            ->datalist(array_keys(Lesson::DIFFICULTY_OPTIONS))
                            ->helperText('Diatur terpisah dari jenjang SD/SMP/SMA. Label CEFR hanya deskriptor kemampuan, bukan padanan resmi jenjang.')
                            ->placeholder('Dasar (A1)')
                            ->required()
                            ->maxLength(60),
                        TextInput::make('title')
                            ->label('Judul Pelajaran')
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
                            ->required()
                            ->maxLength(255)
                            ->unique(
                                ignoreRecord: true,
                                modifyRuleUsing: fn (Unique $rule, Get $get) => $rule->where('topic_id', $get('topic_id')),
                            ),
                        Textarea::make('summary')
                            ->label('Ringkasan Singkat')
                            ->rows(2)
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->label('Penjelasan Materi')
                            ->required()
                            ->columnSpanFull(),
                        FileUpload::make('media_path')
                            ->label('Lampiran Gambar atau Audio (Opsional)')
                            ->disk(fn (): string => (string) config('filesystems.uploads_disk', 's3'))
                            ->directory('lesson-media')
                            ->visibility('public')
                            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp', 'audio/mpeg', 'audio/mp4', 'audio/wav'])
                            ->maxSize(5120)
                            ->helperText('Disimpan pada disk persisten (S3 atau Railway Volume) agar tidak hilang saat deploy ulang.')
                            ->columnSpanFull(),
                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(1)
                            ->required(),
                        Toggle::make('is_published')
                            ->label('Tampilkan untuk Siswa')
                            ->default(true),
                    ]),
            ]);
    }
}
