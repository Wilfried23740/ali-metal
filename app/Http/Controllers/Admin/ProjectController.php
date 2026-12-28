<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProjectRequest;
use App\Models\Project;
use App\Models\Service;
use App\Services\ProjectPhotos;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(private readonly ProjectPhotos $photos) {}

    public function index(): View
    {
        return view('admin.projects.index', [
            'projects' => Project::query()->with(['cover', 'service'])->withCount('images')->latestFirst()->paginate(20),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Project);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        $project = Project::create($request->safe()->except('photos'));
        $this->photos->add($project, $request->file('photos', []));

        return redirect()->route('admin.projects.edit', $project)->with('status', $project->is_published ? 'La réalisation est publiée.' : 'Le brouillon est enregistré.');
    }

    public function edit(Project $project): View
    {
        return $this->form($project->load('images'));
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->safe()->except('photos'));
        $this->photos->add($project, $request->file('photos', []));

        return redirect()->route('admin.projects.edit', $project)->with('status', 'Les modifications sont enregistrées.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()->route('admin.projects.index')->with('status', 'La réalisation et ses photos sont supprimées.');
    }

    private function form(Project $project): View
    {
        return view('admin.projects.form', ['project' => $project, 'services' => Service::query()->ordered()->pluck('name', 'id')]);
    }
}
