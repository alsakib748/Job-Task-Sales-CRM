<?php

namespace Database\Factories;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Branch>
 */
class BranchFactory extends Factory
{
    protected $model = Branch::class;

    private array $branches = [
        [
            'name' => 'Gulshan Flagship',
            'code' => 'BR-GUL',
            'address' => 'House 12, Road 5, Gulshan-1, Dhaka 1212',
            'phone' => '02-8834567',
            'email' => 'gulshan@yourcompany.com.bd',
        ],
        [
            'name' => 'Dhanmondi Branch',
            'code' => 'BR-DHA',
            'address' => 'Plot 32, Road 2, Dhanmondi, Dhaka 1209',
            'phone' => '02-9123456',
            'email' => 'dhanmondi@yourcompany.com.bd',
        ],
        [
            'name' => 'Chittagong Agrabad',
            'code' => 'BR-CTG',
            'address' => '34 Agrabad C/A, Chittagong 4100',
            'phone' => '031-723456',
            'email' => 'agrabad@yourcompany.com.bd',
        ],
        [
            'name' => 'Sylhet Zindabazar',
            'code' => 'BR-SYL',
            'address' => 'Zindabazar Point, Sylhet 3100',
            'phone' => '0821-723456',
            'email' => 'sylhet@yourcompany.com.bd',
        ],
        [
            'name' => 'Rajshahi Shaheb Bazar',
            'code' => 'BR-RAJ',
            'address' => 'Shaheb Bazar, Rajshahi 6000',
            'phone' => '0721-771234',
            'email' => 'rajshahi@yourcompany.com.bd',
        ],
    ];

    private int $index = 0;
    public function definition(): array
    {
        // Return each predefined branch once, then fallback (but we only need 5)
        $branch = $this->branches[$this->index % count($this->branches)];
        $this->index++;

        return [
            'name' => $branch['name'],
            'code' => $branch['code'],
            'phone' => $branch['phone'],
            'email' => $branch['email'],
            'address' => $branch['address'],
            'status' => 'active',
        ];
    }
}