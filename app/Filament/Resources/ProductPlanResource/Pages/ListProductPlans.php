<?php

namespace App\Filament\Resources\ProductPlanResource\Pages;

use App\Filament\Resources\ProductPlanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProductPlans extends ListRecords
{
    protected static string $resource = ProductPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Nuevo plan')];
    }
}
