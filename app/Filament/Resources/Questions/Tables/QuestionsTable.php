<?php

namespace App\Filament\Resources\Questions\Tables;

use App\Models\Question;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class QuestionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('lesson_id')
            ->columns([
                TextColumn::make('prompt')
                    ->label('Pertanyaan')
                    ->limit(65)
                    ->searchable(),
                TextColumn::make('lesson.title')
                    ->label('Pelajaran')
                    ->limit(40)
                    ->searchable(),
                TextColumn::make('type')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Question::TYPE_OPTIONS[$state] ?? $state),
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Jenis Latihan')
                    ->options(Question::TYPE_OPTIONS),
                SelectFilter::make('lesson_id')
                    ->label('Pelajaran')
                    ->relationship('lesson', 'title'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
