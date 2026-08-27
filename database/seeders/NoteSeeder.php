<?php

namespace Database\Seeders;

use App\Models\Note;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Note::insert([
            [
                'note_name' => 'first_note',
                'description' => 'first_note_description',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'note_name' => 'second_note',
                'description' => 'second_note_description',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'note_name' => 'third_note',
                'description' => 'third_note_description',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
