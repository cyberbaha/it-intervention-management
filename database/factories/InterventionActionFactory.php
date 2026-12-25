<?php

namespace Database\Factories;

use App\Models\Intervention;
use App\Models\InterventionAction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\InterventionAction>
 */
class InterventionActionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = InterventionAction::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'description_action' => $this->faker->paragraph(),
            'date_intervention' => now()->subHours(3),
            'id_intervention' => Intervention::factory(),
            'id_utilisateur' => User::factory()->technicien(),
        ];
    }
}
