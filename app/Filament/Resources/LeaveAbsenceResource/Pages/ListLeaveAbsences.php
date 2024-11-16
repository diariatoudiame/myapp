<?php

namespace App\Filament\Resources\LeaveAbsenceResource\Pages;

use App\Filament\Resources\LeaveAbsenceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLeaveAbsences extends ListRecords
{
    protected static string $resource = LeaveAbsenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
