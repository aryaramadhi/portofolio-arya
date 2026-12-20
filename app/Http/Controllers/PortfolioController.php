<?php

namespace App\Http\Controllers;

use App\Jobs\SendContactNotificationJob;
use App\Models\Category;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Message;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function home()
    {
        $featuredProjects = Project::with(['category', 'technologies'])
            ->where('status', 'published')
            ->where('is_featured', true)
            ->latest()
            ->take(3)
            ->get();

        $skills = Skill::orderBy('category')->orderBy('name')->get();

        return view('home', compact('featuredProjects', 'skills'));
    }

    public function about()
    {
        $educations = Education::latest()->get();
        $experiences = Experience::latest()->get();

        return view('about', compact('educations', 'experiences'));
    }

    public function skills()
    {
        $skills = Skill::orderBy('category')->orderBy('name')->get()->groupBy('category');

        return view('skills', compact('skills'));
    }

    public function projects(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $search = trim((string) $request->query('search', ''));
        $categorySlug = trim((string) $request->query('category', ''));

        $query = Project::with(['category', 'technologies'])
            ->where('status', 'published')
            ->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('summary', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($categorySlug !== '') {
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        $projects = $query->paginate(6)->withQueryString();

        return view('projects.index', compact('projects', 'categories', 'search', 'categorySlug'));
    }

    public function projectDetail(Project $project)
    {
        $project->load(['category', 'technologies']);

        return view('projects.show', compact('project'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function sendMessage(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $message = Message::create($data);

        SendContactNotificationJob::dispatch($message);

        return back()->with('success', 'Pesan berhasil dikirim! Terima kasih telah menghubungi.');
    }
}