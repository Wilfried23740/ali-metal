<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Service;
use App\Services\ImageStorage;
use App\Support\Picture;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Exceptions\DecoderException;
use Tests\TestCase;

class ImageStorageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function store(int $width = 1200, int $height = 900): string
    {
        // La variable garde le fichier temporaire en vie pendant la lecture.
        $file = UploadedFile::fake()->image('photo.jpg', $width, $height);

        return app(ImageStorage::class)->store($file->path(), 'projects');
    }

    public function test_images_are_converted_to_webp_without_enlargement(): void
    {
        $picture = Picture::from($this->store());

        $this->assertSame([1200, 900], [$picture->width, $picture->height]);
        $this->assertSame([480, 960, 1200], array_keys($picture->files()));

        foreach ($picture->files() as $width => $file) {
            $size = getimagesize(Storage::disk('public')->path($file));
            $this->assertSame([$width, 'image/webp'], [$size[0], $size['mime']]);
        }
    }

    public function test_large_images_are_reduced(): void
    {
        $this->assertSame([480, 960, 1920], array_keys(Picture::from($this->store(2400, 1600))->files()));
    }

    public function test_a_file_that_is_not_an_image_is_rejected_and_leaves_nothing(): void
    {
        $file = UploadedFile::fake()->createWithContent('photo.jpg', '<?php echo 1;');
        $this->assertFileExists($file->path());

        try {
            app(ImageStorage::class)->store($file->path(), 'projects');
            $this->fail('Le fichier aurait dû être refusé.');
        } catch (DecoderException) {
            $this->assertSame([], Storage::disk('public')->allFiles());
        }
    }

    public function test_deleting_a_project_deletes_its_files(): void
    {
        $project = Project::factory()->create();
        ProjectImage::factory(2)->for($project)->sequence(fn () => ['path' => $this->store()])->create();
        $this->assertCount(6, Storage::disk('public')->allFiles());

        $project->delete();

        $this->assertSame([], Storage::disk('public')->allFiles());
        $this->assertDatabaseCount('project_images', 0);
    }

    public function test_replacing_a_service_image_deletes_only_the_old_files(): void
    {
        $service = Service::factory()->create(['image_path' => $this->store()]);
        $service->update(['image_path' => $new = $this->store()]);

        $this->assertEqualsCanonicalizing(array_values(Picture::from($new)->files()), Storage::disk('public')->allFiles());
    }

    public function test_files_survive_a_cancelled_transaction(): void
    {
        $image = ProjectImage::factory()->create(['path' => $this->store()]);

        DB::beginTransaction();
        $image->delete();
        DB::rollBack();

        $this->assertCount(3, Storage::disk('public')->allFiles());
        $this->assertModelExists($image);
    }
}
