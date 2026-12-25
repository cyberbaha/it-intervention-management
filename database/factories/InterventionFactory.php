<?php

namespace Database\Factories;

use App\Models\Intervention;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Intervention>
 */
class InterventionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Intervention::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $createdAt = now()->subDays($this->faker->numberBetween(1, 14))->subHours($this->faker->numberBetween(1, 20));
        $statut = $this->faker->randomElement(Intervention::STATUTS);

        return [
            'titre' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(),
            'priorite' => $this->faker->randomElement(Intervention::PRIORITES),
            'statut' => $statut,
            'date_creation' => $createdAt,
            'date_resolution' => $statut === 'Terminée' ? (clone $createdAt)->addHours(4) : null,
            'id_demandeur' => User::factory()->employe(),
            'id_technicien' => $statut === 'En attente' ? null : User::factory()->technicien(),
            'id_equipement' => null,
        ];
    }

    public function enAttente(): self
    {
        return $this->state(function () {
            return [
                'statut' => 'En attente',
                'date_resolution' => null,
                'id_technicien' => null,
            ];
        });
    }

    public function enCours(): self
    {
        return $this->state(function () {
            return [
                'statut' => 'En cours',
                'date_resolution' => null,
                'id_technicien' => User::factory()->technicien(),
            ];
        });
    }

    public function terminee(): self
    {
        return $this->state(function () {
            return [
                'statut' => 'Terminée',
                'date_resolution' => now(),
                'id_technicien' => User::factory()->technicien(),
            ];
        });
    }
}
