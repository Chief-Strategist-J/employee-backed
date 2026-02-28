<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'designation' => $this->faker->randomElement([
                'Software Engineer',
                'Senior Software Engineer',
                'HR Executive',
                'Accountant',
                'Team Lead',
                'Manager',
            ]),
            'join_date' => $this->faker->dateTimeBetween('-10 years', 'now')->format('Y-m-d'),
            'is_active' => $this->faker->boolean(75),
        ];
    }
}
