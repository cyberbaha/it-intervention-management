<?php

namespace Database\Factories;

use App\Models\BaseDeConnaissance;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BaseDeConnaissance>
 */
class BaseDeConnaissanceFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = BaseDeConnaissance::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'titre' => $this->faker->sentence(4),
            'categorie' => $this->faker->randomElement(BaseDeConnaissance::CATEGORIES),
            'probleme' => $this->faker->paragraph(),
            'solution' => $this->faker->paragraph(),
            'id_auteur' => User::factory()->administrateur(),
        ];
    }
}
