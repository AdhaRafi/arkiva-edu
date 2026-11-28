<?php

namespace App\Filament\Resources\Lessons\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class LessonsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('title')
                    ->label('Judul Pelajaran')
                    ->weight('bold')
                    ->searchable(),
                TextColumn::make('topic.learningLevel.name')
                    ->label('Jenjang')
                    ->badge(),
                TextColumn::make('topic.title')
                    ->label('Topik')
                    ->searchable(),
                TextColumn::make('difficulty')
                    ->label('Kesulitan'),
                TextColumn::make('questions_count')
                    ->counts('questions')
                    ->label('Soal'),
                ToggleColumn::make('is_published')
                    ->label('Terbit'),
            ])
            ->filters([
                SelectFilter::make('topic_id')
                    ->label('Topik')
                    ->relationship('topic', 'title'),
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
