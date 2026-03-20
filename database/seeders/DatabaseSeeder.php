<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Grace',
            'email' => 'gracy@bentraytech.com',
            'password' => 'grace123',
        ]);

        $categories = [
            [
                'name' => 'Headwear',
                'description' => 'Stylish and comfortable headwear for all occasions.',
                'status' => 'active',
            ],
            [
                'name' => 'Bags',
                'description' => 'Stylish and functional bags for everyday use.',
                'status' => 'active',
            ],
            [
                'name' => 'Eyewear',
                'description' => 'Stylish and protective eyewear for various needs.',
                'status' => 'active',
            ],

                [
                    'name' => 'Watches',
                    'description' => 'Elegant and trendy watches for every style.',
                    'status' => 'active',
                ],
                [
                    'name' => 'Wallets',
                    'description' => 'Stylish and functional wallets for everyday use.',
                    'status' => 'active',
                ]
        ];
        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }
        
    }
}
