<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArticlesTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('articles')->insert([
            [
                'title' => 'Cómo instalar Laravel paso a paso',
                'body' => 'Guía práctica para configurar Laravel en tu entorno local.',
                'date' => now(),
                'user_id' => 1, // pertenece a Yanira
            ],
            [
                'title' => 'Blade Templates: la magia de Laravel',
                'body' => 'Una introducción a las plantillas Blade y su poder.',
                'date' => now(),
                'user_id' => 2, // pertenece a Jose
            ],
        ]);
    }
}
