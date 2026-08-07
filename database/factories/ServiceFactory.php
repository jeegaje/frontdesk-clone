<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Problem;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $problems = Problem::pluck('id');
        $operators = User::where('role_id', 2)->pluck('id');

        $vowels = ['a', 'i', 'u', 'e', 'o'];
        $third_party = fake()->boolean();
        $has_note = fake()->boolean();
        $is_processed = fake()->boolean();

        $token = fake()->numberBetween(1, 99);
        $number = fake()->randomNumber(6, true);
        $unit = Str::upper('T'.fake()->randomLetter().fake()->randomElement($vowels).'-'.fake()->numberBetween(1, 3));
        $problem = fake()->randomElement($problems);
        $note = fake()->sentence();
        $date = Carbon::today();

        return [
            'session_id' => Str::uuid(),
            'token' => $token,
            'full_name' => fake()->name(),
            'employee_number' => $third_party ? null : $number,
            'unit' => $third_party ? null : $unit,
            'type_id' => $third_party ? 2 : 1,
            'email' => fake()->email(),
            'problem_id' => $problem,
            'description' => ($has_note || in_array($problem, [5, 9]) ? $note : null),
            'status_id' => $is_processed ? 2 : 4,
            'operator_id' => $is_processed ? fake()->randomElement($operators) : null,
            'date' => $date->format('Y-m-d'),
        ];
    }
}
