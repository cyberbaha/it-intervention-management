<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BaseDeConnaissance extends Model
{
    use HasFactory;

    /**
     * Catégories proposées pour les articles.
     *
     * @var array<int, string>
     */
    public const CATEGORIES = [
        'Général',
        'Matériel',
        'Réseau',
        'Système',
        'Logiciel',
        'Messagerie',
        'Imprimante',
        'Sécurité',
        'Autre',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'titre',
        'categorie',
        'probleme',
        'solution',
        'id_auteur',
    ];

    protected $casts = [
        'id_auteur' => 'integer',
    ];

    // ------------------------------------------------------------------
    // Relationships
    // ------------------------------------------------------------------

    /**
     * The user (administrator) who authored this article.
     */
    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_auteur');
    }
}
