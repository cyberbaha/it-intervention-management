<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Intervention extends Model
{
    use HasFactory;

    /**
     * Priorités possibles d'une demande d'intervention.
     *
     * @var array<int, string>
     */
    public const PRIORITES = ['Faible', 'Moyenne', 'Haute', 'Critique'];

    /**
     * Statuts du workflow d'intervention.
     *
     * @var array<int, string>
     */
    public const STATUTS = ['En attente', 'En cours', 'Terminée'];

    /**
     * Transitions de statut autorisées.
     *
     * @var array<string, array<int, string>>
     */
    public const TRANSITIONS = [
        'En attente' => ['En cours'],
        'En cours'   => ['Terminée'],
        'Terminée'   => [],
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'titre',
        'description',
        'priorite',
        'statut',
        'date_creation',
        'date_resolution',
        'id_demandeur',
        'id_technicien',
        'id_equipement',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_creation'   => 'datetime',
        'date_resolution' => 'datetime',
        'id_demandeur'    => 'integer',
        'id_technicien'   => 'integer',
        'id_equipement'   => 'integer',
    ];

    // ------------------------------------------------------------------
    // Relationships
    // ------------------------------------------------------------------

    /**
     * The employee who submitted this intervention request.
     */
    public function demandeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_demandeur');
    }

    /**
     * The technician assigned to this intervention request.
     */
    public function technicien(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_technicien');
    }

    /**
     * The equipment related to this intervention request (optional).
     */
    public function equipement(): BelongsTo
    {
        return $this->belongsTo(Equipement::class, 'id_equipement');
    }

    /**
     * Technical actions recorded while handling this intervention.
     */
    public function actions(): HasMany
    {
        return $this->hasMany(InterventionAction::class, 'id_intervention');
    }
}
