<?php

namespace App\Filament\Resources\OrphelinResource\Pages;

use App\Filament\Resources\OrphelinResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOrphelin extends EditRecord
{
    protected static string $resource = OrphelinResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
