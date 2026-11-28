<?php

namespace App\Filament\Resources\LearningLevels\Pages;

use App\Filament\Resources\LearningLevels\LearningLevelResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditLearningLevel extends EditRecord
{
    protected static string $resource = LearningLevelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
