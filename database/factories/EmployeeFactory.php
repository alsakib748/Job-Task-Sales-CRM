<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    // Real Bengali names
    private array $firstNames = ['Abdur', 'Rafiq', 'Shahid', 'Nasir', 'Monir', 'Kamal', 'Jamal', 'Sabbir', 'Ripon', 'Anwar'];
    private array $lastNames = ['Hossain', 'Islam', 'Uddin', 'Rahman', 'Khan', 'Ahmed', 'Chowdhury', 'Miah'];

    public function definition(): array
    {
        $firstName = $this->faker->randomElement($this->firstNames);
        $lastName = $this->faker->randomElement($this->lastNames);
        $name = $firstName . ' ' . $lastName;
        $operator = $this->faker->randomElement(['017', '018', '019']);
        $phone = '+880' . $operator . $this->faker->numerify('######');

        // Create the associated user with a known password "password"
        $user = User::factory()->create([
            'name' => $name,
            'email' => strtolower($firstName . '.' . $lastName . rand(1, 99) . '@company.com.bd'),
            'password' => bcrypt('password'),
        ]);

        return [
            'user_id' => $user->id,
            'branch_id' => Branch::factory(), // will be overridden in seeder
            'employee_code' => strtoupper($this->faker->unique()->bothify('EMP-####')),
            'phone' => $phone,
            'address' => $this->faker->address(), // generic, we can add local one
            'designation' => $this->faker->randomElement(['Sales Executive', 'Senior Sales', 'Branch Manager', 'Cashier', 'Support Staff']),
            'joining_date' => $this->faker->dateTimeBetween('-3 years', 'now')->format('Y-m-d'),
            'status' => 'active',
        ];
    }
}