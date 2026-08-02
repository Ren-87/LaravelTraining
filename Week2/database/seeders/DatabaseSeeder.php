<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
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
    User::factory()
        ->count(10)
        ->has(
            Category::factory()
                ->count(3)
                ->has(
                    Product::factory()->count(5)
                )
        )
        ->create();

    Tag::factory()->count(20)->create();
    Product::all()->each(function ($product) {
    $product->tags()->attach(
        Tag::inRandomOrder()->take(rand(1, 3))->pluck('id')
    );
});
    }
}
