<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    use HasFactory;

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
    ];

    // ------------------------------------------------------------------
    // Relationships
    // ------------------------------------------------------------------

    /**
     * The employee who created this ticket.
     */
    public function demandeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_demandeur');
    }

    /**
     * The technician assigned to this ticket.
     */
    public function technicien(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_technicien');
    }

    /**
     * The equipment linked to this ticket (optional).
     */
    public function equipement(): BelongsTo
    {
        return $this->belongsTo(Equipement::class, 'id_equipement');
    }

    /**
     * All interventions / action logs on this ticket.
     */
    public function interventions(): HasMany
    {
        return $this->hasMany(Intervention::class, 'id_ticket');
    }
}
