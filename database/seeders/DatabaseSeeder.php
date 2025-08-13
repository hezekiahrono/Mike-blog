<?php

namespace Database\Seeders;
use App\Models\User;
use App\Models\Country;
use App\Models\City;
use App\Models\Tag;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


  

use Illuminate\Database\Console\Seeds\WithoutModelEvents;



use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\User::factory(10)->create();

        \App\Models\User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Country::create(['name' => 'United Kingdom']);
        Country::create(['name' => 'Greece']);

        City::create(['country_id'=>1, 'name' => 'London']);
         City::create(['country_id'=>1, 'name' => 'Liverpool']);
          City::create(['country_id'=>1, 'name' => 'Manchester']);

           City::create(['country_id'=>2, 'name' => 'Santorini']);
         City::create(['country_id'=>2, 'name' => 'Athens']);
          City::create(['country_id'=>2, 'name' => 'Patra']);

           Tag::create(['name' => 'Laravel', 'slug'=>'Laravel']);
           Tag::create(['name' => 'Vue', 'slug'=>'Vue-js']);
           Tag::create(['name' => 'Livewire', 'slug'=>'Live-wire']);

       
    }
}
