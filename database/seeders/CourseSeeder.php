<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        Course::create(['title' => 'Основы веб-разработки', 'type' => 'Повышение квалификации']);
        Course::create(['title' => 'Разработчик веб и мультимедийных приложений', 'type' => 'Переподготовка']);
        Course::create(['title' => 'Охрана труда для руководителей', 'type' => 'Охрана труда']);
    }
}