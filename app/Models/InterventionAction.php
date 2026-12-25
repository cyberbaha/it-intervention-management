<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InterventionAction extends Model
{
    use HasFactory;

    protected $table = 'intervention_actions';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'description_action',
        'date_intervention',
        'id_intervention',
        'id_utilisateur',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_intervention' => 'datetime',
        'id_intervention'   => 'integer',
        'id_utilisateur'    => 'integer',
    ];

    public function intervention(): BelongsTo
    {
        return $this->belongsTo(Intervention::class, 'id_intervention');
    }

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_utilisateur');
    }
}
