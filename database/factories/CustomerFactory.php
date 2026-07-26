<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    private array $firstName = [
        'Md.',
        'Mohammad',
        'Abdul',
        'Fatema',
        'Ayesha',
        'Tania',
        'Rina',
        'Sharmin',
        'Nasrin',
        'Rakib',
        'Hasan',
        'Rahim',
        'Karim',
        'Shahin',
        'Sohag',
        'Nurul',
        'Jannat',
        'Sadia',
        'Mousumi',
        'Fahmida',
        'Tanvir',
        'Imran',
        'Shuvo',
        'Rasel',
        'Mehedi',
        'Shanta',
        'Sakib',
    ];

    private array $lastName = [
        'Hossain',
        'Islam',
        'Uddin',
        'Ahmed',
        'Hasan',
        'Khan',
        'Rahman',
        'Chowdhury',
        'Akter',
        'Begum',
        'Khatun',
        'Sultana',
        'Miah',
        'Sheikh',
        'Ali',
        'Mahmud',
    ];
    public function definition(): array
    {
        $operator = $this->faker->randomElement(['017', '018', '019', '015', '016']);
        $phone = '+880' . $operator . $this->faker->numerify('######'); // 8 digits after operator
        $status = $this->faker->randomElement(['active', 'active', 'active', 'inactive', 'lost']);
        $firstName = $this->faker->randomElement($this->firstName);
        $lastName = $this->faker->randomElement($this->lastName);
        $name = trim($firstName . ' ' . $lastName);

        return [
            'customer_code' => strtoupper($this->faker->unique()->bothify('CUST-####')),
            'name' => $name,
            'email' => strtolower(str_replace(['.', ' '], '', $firstName . $lastName . rand(10, 99) . '@gmail.com')),
            'phone' => $phone,
            'address' => $this->bangladeshAddress(),
            'birth_date' => $this->faker->dateTimeBetween('-50 years', '-18 years')->format('Y-m-d'),
            'purchase_count' => $this->faker->numberBetween(0, 30),
            'last_purchase_at' => $status === 'active' ? $this->faker->dateTimeBetween('-6 months', 'now') : null,
            'status' => $status,
        ];
    }

    private function bangladeshAddress(): string
    {
        $areas = [
            'House 12, Road 4, Gulshan-1, Dhaka 1212',
            'Flat B2, 45 Dhanmondi R/A, Dhaka 1209',
            '23/A Mirpur DOHS, Dhaka 1216',
            '87 Bashundhara R/A, Block C, Dhaka 1229',
            '12 Agrabad C/A, Chittagong 4100',
            '34 Halishahar, Chittagong 4216',
            'Zindabazar, Sylhet 3100',
            'Shaheb Bazar, Rajshahi 6000',
            'Daulatpur, Khulna 9202',
            'Notun Bazar, Barisal 8200',
        ];

        return $this->faker->randomElement($areas);
    }

    /**
     * Indicate that the customer is active.
     */
    public function active(): Factory
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'active',
            'last_purchase_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ]);
    }

}
