<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Services\ProjectPhotos;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Les routes sont imbriquées : une photo n'est trouvée que dans sa réalisation. */
class ProjectImageController extends Controller
{
    public function update(Request $request, Project $project, ProjectImage $image): RedirectResponse
    {
        $image->update($request->validate(['alt' => ['nullable', 'string', 'max:200']]));

        return $this->back($project, 'La description de la photo est enregistrée.');
    }

    public function move(Request $request, Project $project, ProjectImage $image, ProjectPhotos $photos): RedirectResponse
    {
        $to = $request->validate(['to' => ['required', Rule::in(['cover', 'before', 'after'])]])['to'];
        $position = $photos->position($image);
        $photos->moveTo($image, match ($to) {
            'cover' => 0,
            'before' => $position - 1,
            'after' => $position + 1,
        });

        return $this->back($project, $to === 'cover' ? 'La photo de couverture est changée.' : 'L\'ordre des photos est enregistré.');
    }

    public function destroy(Project $project, ProjectImage $image): RedirectResponse
    {
        $image->delete();

        return $this->back($project, 'La photo est supprimée.');
    }

    private function back(Project $project, string $status): RedirectResponse
    {
        return redirect()->to(route('admin.projects.edit', $project).'#photos')->with('status', $status);
    }
}
