<?php

namespace App\Filament\Resources\EmployeeResource\Pages;

use App\Filament\Resources\EmployeeResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Employee;

class CreateEmployee extends CreateRecord
{
    protected static string $resource = EmployeeResource::class;

    /**
     * Surcharge de la méthode pour créer l'employé avec les données.
     */
    protected function handleRecordCreation(array $data): Employee
    {
        // Appel à la méthode createEmployee définie dans EmployeeResource et retour de l'employé créé
        return EmployeeResource::createEmployee($data);


    }

}
