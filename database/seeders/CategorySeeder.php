<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::insert([
            [
            'category_name'=>'Work',
            'notes_id_fk'=>1
            ],
            [
            'category_name'=>'Personal',
            'notes_id_fk'=>2
            ],
            [
            'category_name'=>'Learning',
            'notes_id_fk'=>3
            ],
            [
            'category_name'=>'Projects',
            'notes_id_fk'=>1
            ],
        ]);
    }
}
