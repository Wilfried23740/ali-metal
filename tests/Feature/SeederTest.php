<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Service;
use App\Models\User;
use App\Services\SettingsRepository;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_content_is_labelled_repeatable_and_removable(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
        $files = count(Storage::disk('public')->allFiles());
        $this->seed(DatabaseSeeder::class);

        $this->assertCount($files, Storage::disk('public')->allFiles());
        $this->assertSame([5, 6], [Service::count(), Project::count()]);
        $this->assertSame(0, Project::where('is_demo', false)->count());
        $this->assertSame(0, ProjectImage::where('is_demo', false)->count());
        $this->assertSame(0, Service::whereNotNull('image_path')->where('image_is_demo', false)->count());
        $this->assertSame(0, User::count());

        $this->assertSame([23, 0], [Product::count(), Product::where('is_demo', false)->count()]);

        $real = Project::factory()->create();
        $this->artisan('ali:remove-demo', ['--force' => true])->assertSuccessful();

        $this->assertSame([$real->id], Project::pluck('id')->all());
        $this->assertSame(0, Service::whereNotNull('image_path')->count());
        $this->assertSame([0, 0], [Product::count(), ProductCategory::count()]);
        $this->assertNull(app(SettingsRepository::class)->get('hero_image'));
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_seeding_never_overwrites_an_edited_service(): void
    {
        $this->seed(ServiceSeeder::class);
        Service::where('slug', 'ferronnerie')->first()->update(['name' => 'Ferronnerie d\'art']);
        $this->seed(ServiceSeeder::class);

        $this->assertSame(5, Service::count());
        $this->assertDatabaseHas('services', ['slug' => 'ferronnerie', 'name' => 'Ferronnerie d\'art']);
    }

    public function test_production_is_seeded_without_demo_content(): void
    {
        $this->app['env'] = 'production';
        $this->artisan('db:seed', ['--force' => true])->assertSuccessful();

        $this->assertSame([5, 0, 0], [Service::count(), Project::count(), Product::count()]);
    }
}
