<?php

namespace App\Models;

use App\Enums\Role;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'mot_de_passe',
        'password',
        'role',
        'departement',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // ------------------------------------------------------------------
    // Accessors / Mutators
    // ------------------------------------------------------------------

    public function getFullNameAttribute(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function setMotDePasseAttribute(string $value): void
    {
        $this->attributes['password'] = \Illuminate\Support\Facades\Hash::make($value);
    }

    // ------------------------------------------------------------------
    // Role helpers
    // ------------------------------------------------------------------

    public function isEmploye(): bool
    {
        return $this->role === Role::EMPLOYE;
    }

    public function isTechnicien(): bool
    {
        return $this->role === Role::TECHNICIEN;
    }

    public function isAdministrateur(): bool
    {
        return $this->role === Role::ADMIN;
    }

    // ------------------------------------------------------------------
    // Suppression
    // ------------------------------------------------------------------

    public function aDesRessourcesLiees(): bool
    {
        return $this->resumerDependances() !== '';
    }

    public function resumerDependances(): string
    {
        $counts = [
            'intervention demandée' => (int) $this->interventions_created_count,
            'intervention assignée' => (int) $this->interventions_assigned_count,
            'équipement' => (int) $this->equipements_count,
            'action technique' => (int) $this->actions_count,
            'article' => (int) $this->base_de_connaissances_count,
        ];

        $parts = [];
        foreach ($counts as $label => $n) {
            if ($n > 0) {
                $parts[] = $n . ' ' . \Illuminate\Support\Str::plural($label, $n);
            }
        }

        return implode(', ', $parts);
    }

    // ------------------------------------------------------------------
    // Relationships
    // ------------------------------------------------------------------

    public function equipements(): HasMany
    {
        return $this->hasMany(Equipement::class, 'id_utilisateur');
    }

    /**
     * Intervention requests submitted by this user (as demandeur).
     */
    public function interventionsCreated(): HasMany
    {
        return $this->hasMany(Intervention::class, 'id_demandeur');
    }

    /**
     * Intervention requests assigned to this user (as technicien).
     */
    public function interventionsAssigned(): HasMany
    {
        return $this->hasMany(Intervention::class, 'id_technicien');
    }

    /**
     * Technical actions recorded by this user.
     */
    public function actions(): HasMany
    {
        return $this->hasMany(InterventionAction::class, 'id_utilisateur');
    }

    /**
     * Knowledge base articles authored by this user.
     */
    public function baseDeConnaissances(): HasMany
    {
        return $this->hasMany(BaseDeConnaissance::class, 'id_auteur');
    }
}
