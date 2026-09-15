<?php

namespace App\Models;

use App\Enums\Role;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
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

    /**
     * Get the user's full name (Prénom + Nom).
     */
    public function getFullNameAttribute(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    /**
     * Allow setting via 'mot_de_passe' (maps to password column).
     * User::create(['mot_de_passe' => 'secret'])
     */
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
    // Relationships
    // ------------------------------------------------------------------

    /**
     * Equipment currently assigned to this user.
     */
    public function equipements(): HasMany
    {
        return $this->hasMany(Equipement::class, 'id_utilisateur');
    }

    /**
     * Tickets created by this user (as demandeur).
     */
    public function ticketsCreated(): HasMany
    {
        return $this->hasMany(Ticket::class, 'id_demandeur');
    }

    /**
     * Tickets assigned to this user (as technicien).
     */
    public function ticketsAssigned(): HasMany
    {
        return $this->hasMany(Ticket::class, 'id_technicien');
    }

    /**
     * Interventions authored by this user.
     */
    public function interventions(): HasMany
    {
        return $this->hasMany(Intervention::class, 'id_utilisateur');
    }

    /**
     * Knowledge base articles authored by this user.
     */
    public function baseDeConnaissances(): HasMany
    {
        return $this->hasMany(BaseDeConnaissance::class, 'id_auteur');
    }
}
