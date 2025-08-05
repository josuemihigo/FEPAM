<?php

namespace App\Filament\Resources\OrphelinResource\Pages;

use App\Filament\Resources\OrphelinResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListOrphelins extends ListRecords
{
    protected static string $resource = OrphelinResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
