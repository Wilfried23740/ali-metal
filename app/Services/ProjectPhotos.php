<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

/** Photos d'une réalisation. La première dans l'ordre est la couverture. */
class ProjectPhotos
{
    public function __construct(private readonly ImageStorage $images) {}

    /** @param array<UploadedFile> $files Fichiers validés. */
    public function add(Project $project, array $files): void
    {
        $order = (int) $project->images()->max('sort_order');

        foreach ($files as $file) {
            $path = $this->images->store($file->getPathname(), 'projects');

            try {
                $project->images()->create(['path' => $path, 'is_demo' => false, 'sort_order' => ++$order]);
            } catch (Throwable $e) {
                $this->images->delete($path);

                throw $e;
            }
        }
    }

    /** Place la photo au rang demandé (0 = couverture) et renumérote les autres. */
    public function moveTo(ProjectImage $image, int $position): void
    {
        DB::transaction(function () use ($image, $position): void {
            $ids = ProjectImage::query()->where('project_id', $image->project_id)->whereKeyNot($image->id)->orderBy('sort_order')->orderBy('id')->lockForUpdate()->pluck('id')->all();
            array_splice($ids, max(0, $position), 0, [$image->id]);

            foreach ($ids as $order => $id) {
                ProjectImage::query()->whereKey($id)->update(['sort_order' => $order + 1]);
            }
        });
    }

    public function position(ProjectImage $image): int
    {
        return (int) ProjectImage::query()->where('project_id', $image->project_id)->orderBy('sort_order')->orderBy('id')->pluck('id')->search($image->id);
    }
}
