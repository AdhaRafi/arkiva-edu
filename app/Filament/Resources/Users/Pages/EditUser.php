<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->hidden(fn (): bool => $this->record->getKey() === Auth::id()),
        ];
    }

    protected function afterSave(): void
    {
        // Prevent the currently signed-in administrator from locking themselves out.
        if ($this->record->getKey() === Auth::id()) {
            return;
        }

        $this->record->is_admin = (bool) ($this->data['is_admin'] ?? false);
        $this->record->save();
    }
}
