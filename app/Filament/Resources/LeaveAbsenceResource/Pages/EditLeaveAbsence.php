<?php

namespace App\Filament\Resources\LeaveAbsenceResource\Pages;

use App\Filament\Resources\LeaveAbsenceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLeaveAbsence extends EditRecord
{
    protected static string $resource = LeaveAbsenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
