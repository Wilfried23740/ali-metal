<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    private const PER_PAGE = 12;

    public function index(Request $request): View
    {
        $slug = $request->query('categorie');
        abort_if(is_array($slug), 404);
        $current = blank($slug) ? null : Service::published()->where('slug', $slug)->firstOrFail();

        return view('public.projects.index', [
            'current' => $current,
            // Seules les catégories qui contiennent des réalisations servent de filtre.
            'categories' => Service::published()->ordered()->whereHas('projects', fn (Builder $query) => $query->where('is_published', true))->get(),
            'projects' => Project::published()
                ->when($current, fn (Builder $query) => $query->whereBelongsTo($current))
                ->with(['cover', 'service'])->latestFirst()
                ->paginate(self::PER_PAGE)->withQueryString(),
        ]);
    }

    public function show(string $slug): View
    {
        $project = Project::published()->with(['images', 'service'])->where('slug', $slug)->firstOrFail();

        return view('public.projects.show', [
            'project' => $project,
            'similar' => Project::published()->whereBelongsTo($project->service)->whereKeyNot($project->id)
                ->with(['cover', 'service'])->latestFirst()->limit(3)->get(),
        ]);
    }
}
