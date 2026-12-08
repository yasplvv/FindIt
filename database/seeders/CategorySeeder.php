<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics & Gadgets',
                'description' => 'Smartphones, calculators, earbuds, USB flash drives, power banks, and chargers.',
                'icon' => 'bi-laptop',
            ],
            [
                'name' => 'Books & Stationery',
                'description' => 'Textbooks, notebooks, pencil cases, binders, and drawing instruments.',
                'icon' => 'bi-journal-bookmark',
            ],
            [
                'name' => 'Bags & Backpacks',
                'description' => 'School backpacks, tote bags, laptop sleeves, and PE duffel bags.',
                'icon' => 'bi-backpack',
            ],
            [
                'name' => 'Wallets & ID Cards',
                'description' => 'Student ID cards, library cards, wallets, and card holders.',
                'icon' => 'bi-person-vcard',
            ],
            [
                'name' => 'Keys & Lanyards',
                'description' => 'Locker keys, bike lock keys, keychains, and school lanyards.',
                'icon' => 'bi-key',
            ],
            [
                'name' => 'Water Bottles & Lunchboxes',
                'description' => 'Tumblers, thermoses, reusable water bottles, and lunch containers.',
                'icon' => 'bi-cup-straw',
            ],
            [
                'name' => 'Clothing & Uniforms',
                'description' => 'School blazers, hoodies, sweaters, caps, and PE jerseys.',
                'icon' => 'bi-bag-heart',
            ],
            [
                'name' => 'Sports Equipment',
                'description' => 'Basketballs, badminton rackets, sports shoes, and gym accessories.',
                'icon' => 'bi-trophy',
            ],
            [
                'name' => 'Glasses & Watches',
                'description' => 'Prescription eyeglasses, sunglasses, wristwatches, and smartbands.',
                'icon' => 'bi-smartwatch',
            ],
            [
                'name' => 'Umbrellas & Others',
                'description' => 'Foldable umbrellas, musical accessories, and miscellaneous personal items.',
                'icon' => 'bi-umbrella',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
