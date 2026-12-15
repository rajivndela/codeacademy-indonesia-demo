<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class FullCurriculaSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CurriculumInstructorSeeder::class,
            CurriculumCategoriesSeeder::class,
            CoreCurriculaSeeder::class,
            ExpandedCurriculaSeeder::class,
            PythonBeginnerCurriculumSeeder::class,
            BootstrapBeginnerCurriculumSeeder::class,
            CurriculumProjectsSeeder::class,
            CurriculumFinalExamSeeder::class,
            PlatformCatalogSeeder::class,
        ]);
    }
}
