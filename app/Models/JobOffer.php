<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobOffer extends Model
{
    use HasFactory;

    // Définir la table associée au modèle (si le nom de la table ne suit pas la convention)
    protected $table = 'job_offers';

    // Définir les attributs mass-assignables
    protected $fillable = [
        'title',
        'description',
        'contract_type',
        'min_salary',
        'max_salary',
        'publication_date',
        'limit_date',
        'status',
        'competences',
        'departement',
        'position',
    ];

    // Définir les attributs qui doivent être traités comme des dates
    protected $dates = [
        'publication_date',
        'limit_date',
        'created_at',
        'updated_at',
    ];

    // Définir les cast pour les attributs JSON (compétences)
    protected $casts = [
        'competences' => 'array',
    ];

    /**
     * Exemple de méthode pour récupérer les offres en cours
     */
    public static function getOpenJobOffers()
    {
        return self::where('status', 'ouverte')
            ->whereDate('limit_date', '>=', now())
            ->get();
    }

    /**
     * Exemple de méthode pour récupérer les offres fermées
     */
    public static function getClosedJobOffers()
    {
        return self::where('status', 'fermee')
            ->get();
    }
}
