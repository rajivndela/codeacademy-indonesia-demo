<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CoreCurriculaSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            HtmlFundamentalsSeeder::class,
            CssMasterySeeder::class,
            JavaScriptProgrammingSeeder::class,
            PhpProgrammingSeeder::class,
            MysqlDatabaseSeeder::class,
            LaravelFrameworkSeeder::class,
        ]);
    }
}
