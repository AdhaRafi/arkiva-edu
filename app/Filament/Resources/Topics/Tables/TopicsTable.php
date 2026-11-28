<?php

namespace App\Filament\Resources\Topics\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TopicsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('title')
                    ->label('Judul Topik')
                    ->weight('bold')
                    ->searchable(),
                TextColumn::make('learningLevel.name')
                    ->label('Jenjang')
                    ->badge(),
                TextColumn::make('lessons_count')
                    ->counts('lessons')
                    ->label('Pelajaran'),
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
                ToggleColumn::make('is_published')
                    ->label('Terbit'),
            ])
            ->filters([
                SelectFilter::make('learning_level_id')
                    ->label('Jenjang')
                    ->relationship('learningLevel', 'name'),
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
