<?php

namespace App\Filament\Resources\LearningLevels;

use App\Filament\Resources\LearningLevels\Pages\CreateLearningLevel;
use App\Filament\Resources\LearningLevels\Pages\EditLearningLevel;
use App\Filament\Resources\LearningLevels\Pages\ListLearningLevels;
use App\Filament\Resources\LearningLevels\Schemas\LearningLevelForm;
use App\Filament\Resources\LearningLevels\Tables\LearningLevelsTable;
use App\Models\LearningLevel;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class LearningLevelResource extends Resource
{
    protected static ?string $model = LearningLevel::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $navigationLabel = 'Jenjang Sekolah';

    protected static ?string $modelLabel = 'Jenjang Sekolah';

    protected static ?string $pluralModelLabel = 'Jenjang Sekolah';

    protected static string|UnitEnum|null $navigationGroup = 'Materi Belajar';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return LearningLevelForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LearningLevelsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLearningLevels::route('/'),
            'create' => CreateLearningLevel::route('/create'),
            'edit' => EditLearningLevel::route('/{record}/edit'),
        ];
    }
}
