<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subcat=Category::whereNotNull('parent_id')->get();
        foreach($subcat as $subcatg){
            Product::factory(5)->create([
'category_id'=>$subcatg->id
            ]);
        }
    }
}
