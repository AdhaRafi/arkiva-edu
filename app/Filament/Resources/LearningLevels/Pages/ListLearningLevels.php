<?php

namespace App\Filament\Resources\LearningLevels\Pages;

use App\Filament\Resources\LearningLevels\LearningLevelResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLearningLevels extends ListRecords
{
    protected static string $resource = LearningLevelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
