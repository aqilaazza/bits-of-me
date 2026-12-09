<?php

namespace App\Http\Controllers;

use App\Support\DummyPortfolio;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function home(): View
    {
        return view('landing', [
            'profile' => DummyPortfolio::profile(),
            'skills' => DummyPortfolio::skills(),
            'projects' => DummyPortfolio::featuredProjects(),
        ]);
    }

    public function skills(): View
    {
        return view('skills', [
            'profile' => DummyPortfolio::profile(),
            'groups' => DummyPortfolio::skillGroups(),
        ]);
    }

    public function experience(): View
    {
        $experiences = DummyPortfolio::experiences();

        return view('experience', [
            'profile' => DummyPortfolio::profile(),
            'experiences' => $experiences,
            'categories' => array_unique(array_column($experiences, 'category')),
        ]);
    }

    public function contact(): View
    {
        return view('contact', [
            'profile' => DummyPortfolio::profile(),
        ]);
    }

    public function achievements(): View
    {
        return view('achievements', [
            'profile' => DummyPortfolio::profile(),
            'certifications' => DummyPortfolio::certifications(),
            'awards' => DummyPortfolio::awards(),
        ]);
    }

    public function projects(): View
    {
        $projects = DummyPortfolio::projects();

        return view('projects', [
            'profile' => DummyPortfolio::profile(),
            'projects' => $projects,
            'categories' => array_unique(array_column($projects, 'category')),
        ]);
    }

    public function project(string $slug): View
    {
        $project = collect(DummyPortfolio::projects())->firstWhere('slug', $slug);

        abort_if($project === null, 404);

        return view('project-detail', [
            'profile' => DummyPortfolio::profile(),
            'project' => $project,
        ]);
    }
}