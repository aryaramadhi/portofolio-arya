<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectResource;
use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PortfolioApiController extends Controller
{
    public function projects(Request $request)
    {
        $query = Project::with(['category', 'technologies'])
            ->where('status', 'published')
            ->latest();

        if ($request->filled('search')) {
            $search = trim((string) $request->query('search'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('summary', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $slug = trim((string) $request->query('category'));
            $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
        }

        if ($request->filled('tag')) {
            $tagSlug = trim((string) $request->query('tag'));
            $query->whereHas('technologies', fn ($q) => $q->where('slug', $tagSlug));
        }

        $projects = $query->paginate(6)->withQueryString();

        return ProjectResource::collection($projects);
    }

    public function show(string $slug)
    {
        $project = Project::with(['category', 'technologies'])
            ->where('status', 'published')
            ->where('slug', $slug)
            ->firstOrFail();

        return new ProjectResource($project);
    }

    public function categories()
    {
        $categories = Cache::remember('portfolio.categories', 3600, function () {
            return Category::withCount('projects')->orderBy('name')->get(['id', 'name', 'slug']);
        });

        return response()->json([
            'data' => $categories,
        ]);
    }

    public function technologies()
    {
        $technologies = Cache::remember('portfolio.technologies', 3600, function () {
            return Technology::withCount('projects')->orderBy('name')->get(['id', 'name', 'slug']);
        });

        return response()->json([
            'data' => $technologies,
        ]);
    }
}