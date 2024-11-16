<?php

namespace App\Filament\Resources\ContractResource\Pages;

use App\Filament\Resources\ContractResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListContracts extends ListRecords
{
    protected static string $resource = ContractResource::class;

    protected function getHeaderActions(): array
    {
        // Ne montrer le bouton de création que pour les admin/gestionnaires
        if (auth()->user()->isEmployee()) {
            return [];
        }

        return [
            Actions\CreateAction::make(),
        ];
    }

    protected function getTableQuery(): Builder
    {
        $query = parent::getTableQuery();

        // Si c'est un employé, ne montrer que son contrat
        if (auth()->user()->isEmployee()) {
            $query->whereHas('employee.user', function ($q) {
                $q->where('id', auth()->id());
            });
        }

        return $query;
    }

    protected function isTablePaginationEnabled(): bool
    {
        // Désactiver la pagination pour les employés
        return !auth()->user()->isEmployee();
    }

    protected function getTableRecordsPerPageSelectOptions(): array
    {
        // Si c'est un employé, retourner un tableau vide pour désactiver l'option
        if (auth()->user()->isEmployee()) {
            return [];
        }

        return [10, 25, 50, 100];
    }
}
