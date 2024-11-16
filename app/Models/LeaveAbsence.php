<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveAbsence extends Model
{
    use HasFactory;

    // Nom de la table
    protected $table = 'leave_absences';

    // Attributs qui peuvent être remplis via des requêtes
    protected $fillable = [
        'employee_id',
        'type',
        'start_date',
        'end_date',
        'motif',
        'status',
        'comment',
    ];

    // Types possibles pour le champ 'type'
    public const TYPES = [
        'conge_paye',
        'maladie',
        'formation',
        'autre',
    ];

    // Statuts possibles pour le champ 'status'
    public const STATUSES = [
        'en_attente',
        'approuve',
        'refuse',
    ];

    /**
     * Relation avec le modèle Employee
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Vérifie si le congé est en attente d'approbation
     */
    public function isPending(): bool
    {
        return $this->status === 'en_attente';
    }

    /**
     * Marque le congé comme approuvé
     */
    public function approve(): void
    {
        $this->update(['status' => 'approuve']);
    }

    /**
     * Marque le congé comme refusé
     */
    public function refuse(): void
    {
        $this->update(['status' => 'refuse']);
    }

    /**
     * Formatte les dates pour une meilleure lisibilité
     */
    protected $casts = [
        'start_date' => 'date:Y-m-d',
        'end_date' => 'date:Y-m-d',
    ];
}
