<?php

namespace App\Filament\Resources\Questions\Schemas;

use App\Models\Lesson;
use App\Models\Question;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class QuestionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pengaturan Soal')
                    ->columns(2)
                    ->schema([
                        Select::make('lesson_id')
                            ->label('Pelajaran')
                            ->options(fn (): array => Lesson::with('topic.learningLevel')
                                ->orderBy('topic_id')
                                ->orderBy('sort_order')
                                ->get()
                                ->mapWithKeys(fn (Lesson $lesson): array => [
                                    $lesson->id => ($lesson->topic?->learningLevel?->name ?? '-').' - '.$lesson->title,
                                ])
                                ->all())
                            ->searchable()
                            ->required(),
                        Select::make('type')
                            ->label('Jenis Latihan')
                            ->options(Question::TYPE_OPTIONS)
                            ->default(Question::TYPE_MULTIPLE_CHOICE)
                            ->live()
                            ->required(),
                        Textarea::make('prompt')
                            ->label('Pertanyaan atau Instruksi')
                            ->rows(3)
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('correct_answer')
                            ->label('Jawaban Benar')
                            ->helperText('Pisahkan variasi jawaban benar dengan tanda |, contoh: book|books')
                            ->visible(fn (Get $get): bool => $get('type') === Question::TYPE_FILL_BLANK)
                            ->required(fn (Get $get): bool => $get('type') === Question::TYPE_FILL_BLANK)
                            ->columnSpanFull(),
                        Repeater::make('options')
                            ->label(fn (Get $get): string => $get('type') === Question::TYPE_MATCHING
                                ? 'Pasangan Kata dan Arti'
                                : 'Pilihan Jawaban')
                            ->relationship('options')
                            ->orderColumn('sort_order')
                            ->defaultItems(3)
                            ->minItems(2)
                            ->visible(fn (Get $get): bool => in_array($get('type'), [
                                Question::TYPE_MULTIPLE_CHOICE,
                                Question::TYPE_MATCHING,
                            ], true))
                            ->columns(2)
                            ->columnSpanFull()
                            ->schema([
                                TextInput::make('option_text')
                                    ->label(fn (Get $get): string => $get('../../type') === Question::TYPE_MATCHING
                                        ? 'Kata atau Frasa Inggris'
                                        : 'Teks Pilihan')
                                    ->required(),
                                TextInput::make('match_text')
                                    ->label('Arti Bahasa Indonesia')
                                    ->visible(fn (Get $get): bool => $get('../../type') === Question::TYPE_MATCHING)
                                    ->required(fn (Get $get): bool => $get('../../type') === Question::TYPE_MATCHING),
                                Toggle::make('is_correct')
                                    ->label('Tandai sebagai Jawaban Benar')
                                    ->visible(fn (Get $get): bool => $get('../../type') === Question::TYPE_MULTIPLE_CHOICE),
                            ]),
                        Textarea::make('explanation')
                            ->label('Penjelasan Singkat Setelah Menjawab')
                            ->rows(2)
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('sort_order')
                            ->label('Urutan Soal')
                            ->numeric()
                            ->default(1)
                            ->required(),
                    ]),
            ]);
    }
}
