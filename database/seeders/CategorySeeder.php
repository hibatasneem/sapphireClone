<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $women=Category::factory()->create(['name'=>'women','parent_id'=>null]);
        $man=Category::factory()->create(['name'=>'man','parent_id'=>null]);


        Category::factory()->create(['name'=>'Ready-to-wear', 'parent_id' => $women->id]);
        Category::factory()->create(['name' => 'Western', 'parent_id' => $women->id]);
Category::factory()->create(['name' => 'Unstitched', 'parent_id' => $women->id]);
    }
}
