<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Carbon\Carbon;

class ProductSeeder extends Seeder
{
    public function run(): void
{
    $valve = Category::create(['name'=>'Valve','slug'=>'valve']);
    $pipe  = Category::create(['name'=>'Pipe & Fitting','slug'=>'pipe']);
    $elec  = Category::create(['name'=>'Electric','slug'=>'electric']);

    Product::insert([
        // Valve
        ['category_id'=>$valve->id,'name'=>'Valve 1','image'=>'valve1.png','description'=>'Deskripsi singkat tentang Valve 1.'],
        ['category_id'=>$valve->id,'name'=>'Valve 2','image'=>'valve2.png','description'=>'Deskripsi singkat tentang Valve 2.'],
        ['category_id'=>$valve->id,'name'=>'Valve 3','image'=>'valve3.png','description'=>'Deskripsi singkat tentang Valve 3.'],

        // Pipe
        ['category_id'=>$pipe->id,'name'=>'Pipe & Fitting 1','image'=>'pipe1.png','description'=>'Deskripsi singkat Pipe & Fitting 1.'],
        ['category_id'=>$pipe->id,'name'=>'Pipe & Fitting 2','image'=>'pipe2.png','description'=>'Deskripsi singkat Pipe & Fitting 2.'],
        ['category_id'=>$pipe->id,'name'=>'Pipe & Fitting 3','image'=>'pipe3.png','description'=>'Deskripsi singkat Pipe & Fitting 3.'],

        // Electric
        ['category_id'=>$elec->id,'name'=>'Electric 1','image'=>'electric1.png','description'=>'Deskripsi singkat Electric 1.'],
        ['category_id'=>$elec->id,'name'=>'Electric 2','image'=>'electric2.png','description'=>'Deskripsi singkat Electric 2.'],
        ['category_id'=>$elec->id,'name'=>'Electric 3','image'=>'electric3.png','description'=>'Deskripsi singkat Electric 3.'],
    ]);
}}
