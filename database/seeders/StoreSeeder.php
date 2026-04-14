<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Brand;
use App\Models\Products;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        $faker = \Faker\Factory::create('pt_BR');

        $categories = ['Piscina', 'Casa', 'Jardim', 'Iluminação'];
        $categoryIds = [];

        foreach ($categories as $cat) {
            $createdCat = Category::create([
                'name' => $cat,
                'slug' => Str::slug($cat),
                'description' => $faker->sentence(),
            ]);
            $categoryIds[] = $createdCat->id;
        }

        $brands = ['AcquaTech', 'HomeLux', 'EcoGarden', 'MasterPool'];
        $brandIds = [];

        foreach ($brands as $brand) {
            $createdBrand = Brand::create([
                'name' => $brand,
                'slug' => Str::slug($brand),
                'description' => $faker->sentence(),
                'category_id' => $faker->randomElement($categoryIds),
            ]);
            $brandIds[] = $createdBrand->id;
        }

        for ($i = 0; $i < 20; $i++) {
            $name = $faker->unique()->words(3, true);

            $brand = Brand::find($faker->randomElement($brandIds));

            Products::create([
                'name' => ucfirst($name),
                'description' => $faker->paragraph(),
                'price' => $faker->randomFloat(2, 50, 5000),
                'image' => 'products/placeholder.jpg',
                'slug' => Str::slug($name),
                'status' => true,
                'stock' => $faker->numberBetween(0, 100),
                'category_id' => $brand->category_id, 
                'brand_id' => $brand->id,
            ]);
        }
    }
}