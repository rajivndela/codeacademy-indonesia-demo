<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Plan;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\PlatformCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlatformCatalogSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_platform_catalog_seeds_packages_and_a_reviewable_draft_without_demo_accounts(): void
    {
        $adminRole = Role::create(['name' => 'administrator']);
        $admin = User::factory()->create(['role_id' => $adminRole->id]);

        $this->seed(PlatformCatalogSeeder::class);

        $this->assertDatabaseCount('plans', 3);
        $this->assertDatabaseHas('plans', [
            'slug' => 'premium-bulanan',
            'price' => 50000,
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('plans', [
            'slug' => 'premium-tahunan',
            'price' => 500000,
            'is_active' => true,
        ]);

        Setting::where('key', 'site_name')->update(['value' => 'Nama pilihan admin']);
        Plan::where('slug', 'premium-bulanan')->update(['price' => 123456]);
        $this->seed(PlatformCatalogSeeder::class);

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseHas('plans', [
            'slug' => 'premium-bulanan',
            'price' => 123456,
        ]);
        $this->assertDatabaseHas('plans', [
            'slug' => 'premium-tahunan',
            'price' => 500000,
        ]);
        $this->assertDatabaseHas('settings', [
            'key' => 'site_name',
            'value' => 'Nama pilihan admin',
        ]);

        $article = Article::where('slug', 'panduan-memulai-belajar-coding')->firstOrFail();
        $this->assertSame($admin->id, $article->author_id);
        $this->assertSame('draft', $article->status);
        $this->assertNull($article->published_at);
    }
}
