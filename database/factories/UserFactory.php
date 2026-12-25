<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = User::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'nom' => $this->faker->lastName,
            'prenom' => $this->faker->firstName,
            'email' => $this->faker->unique()->safeEmail,
            'email_verified_at' => now(),
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
            'role' => 'Employé',
            'departement' => 'Informatique',
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Un employé (demandeur d'intervention).
     */
    public function employe(): self
    {
        return $this->state(function (array $attributes) {
            return ['role' => 'Employé'];
        });
    }

    /**
     * Un technicien (peut être affecté aux interventions).
     */
    public function technicien(): self
    {
        return $this->state(function (array $attributes) {
            return ['role' => 'Technicien', 'departement' => 'Informatique'];
        });
    }

    /**
     * Un administrateur (supervise tous les espaces).
     */
    public function administrateur(): self
    {
        return $this->state(function (array $attributes) {
            return ['role' => 'Administrateur', 'departement' => 'Informatique'];
        });
    }

    /**
     * Un compte sans e-mail vérifié.
     */
    public function unverified()
    {
        return $this->state(function (array $attributes) {
            return [
                'email_verified_at' => null,
            ];
        });
    }
}
