<?php

namespace Database\Factories;

use App\Models\Equipement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Equipement>
 */
class EquipementFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Equipement::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $categorie = $this->faker->randomElement(Equipement::TYPES);
        $code = 'PC-' . strtoupper($this->faker->unique()->bothify('?????-#####'));

        return [
            'nom' => $categorie . ' ' . strtoupper($this->faker->bothify('??-###')),
            'categorie' => $categorie,
            'description' => $this->faker->sentence(),
            'code_inventaire' => $code,
            'type_equipement' => $categorie,
            'marque' => $this->faker->randomElement(['Dell', 'HP', 'Lenovo', 'Canon', 'Brother']),
            'modele' => $this->faker->word(),
            'numero_serie' => strtoupper($this->faker->unique()->bothify('SN-########')),
            'date_acquisition' => $this->faker->dateTimeBetween('-3 years', '-1 month')->format('Y-m-d'),
            'statut' => 'En service',
            'id_utilisateur' => null,
        ];
    }

    /**
     * Équipement affecté à un utilisateur.
     */
    public function affecteA(User $utilisateur): self
    {
        return $this->state(function (array $attributes) use ($utilisateur) {
            return ['id_utilisateur' => $utilisateur->id];
        });
    }
}
