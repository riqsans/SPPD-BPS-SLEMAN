<?php

namespace App\Filament\Resources\SppdRequestResource\Pages;

use App\Filament\Resources\SppdRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewSppdRequest extends ViewRecord
{
    protected static string $resource = SppdRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
