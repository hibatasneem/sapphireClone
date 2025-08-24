<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
'name'=>'normal user',
'email'=>'n@abcd.com',
'password'=>'password',
'is_admin'=>false,
        ]);
        User::factory()->create([
'name'=>'hiba',
'email'=>'hiba@gmail.com',
'password'=>'hiba1234',
'is_admin'=>true,
        ]);
       User::factory(5)->create();

    }
}
