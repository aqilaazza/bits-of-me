<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\ContactMessage;
use App\Support\PortfolioData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function home(): View
    {
        return view('landing', [
            'profile' => PortfolioData::profile(),
            'skills' => PortfolioData::skills(),
            'projects' => PortfolioData::featuredProjects(),
        ]);
    }

    public function skills(): View
    {
        return view('skills', [
            'profile' => PortfolioData::profile(),
            'groups' => PortfolioData::skillGroups(),
        ]);
    }

    public function experience(): View
    {
        $experiences = PortfolioData::experiences();

        return view('experience', [
            'profile' => PortfolioData::profile(),
            'experiences' => $experiences,
            'categories' => array_values(array_unique(array_column($experiences, 'category'))),
        ]);
    }

    public function contact(): View
    {
        return view('contact', [
            'profile' => PortfolioData::profile(),
        ]);
    }

    public function submitContact(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'subject' => $data['subject'] ?? null,
            'message' => $data['message'],
            'status' => 'new',
        ]);

        $message = 'Terima kasih! Pesan Anda sudah terkirim.';

        if ($request->wantsJson()) {
            return response()->json(['message' => $message]);
        }

        return back()->with('status', $message);
    }

    public function achievements(): View
    {
        return view('achievements', [
            'profile' => PortfolioData::profile(),
            'certifications' => PortfolioData::certifications(),
            'awards' => PortfolioData::awards(),
        ]);
    }

    public function certificate(Certification $certification): View
    {
        return view('certificate-detail', [
            'profile' => PortfolioData::profile(),
            'certificate' => PortfolioData::certification($certification),
        ]);
    }

    public function about(): View
    {
        $experiences = collect(PortfolioData::experiences())
            ->whereIn('category', ['Internship Experience', 'Organizational Experience', 'Leadership & Volunteering'])
            ->values()
            ->all();

        $milestones = [];

        foreach (array_slice(PortfolioData::awards(), 0, 2) as $award) {
            $milestones[] = [
                'type' => 'award',
                'badge' => $award['badge'] ?: 'Award',
                'year' => $award['year'] !== null ? (string) $award['year'] : '',
                'title' => $award['title'],
                'description' => $award['description'] ?: $award['organization'],
                'image' => $award['image'],
            ];
        }

        $certifications = PortfolioData::certifications();

        if (isset($certifications[0])) {
            $certification = $certifications[0];

            $milestones[] = [
                'type' => 'certification',
                'badge' => 'Certification',
                'year' => $certification['issue_date']?->format('Y') ?? '',
                'title' => $certification['title'],
                'description' => $certification['issuer'],
                'image' => $certification['image'],
            ];
        }

        return view('about', [
            'profile' => PortfolioData::profile(),
            'about' => PortfolioData::about(),
            'experiences' => $experiences,
            'milestones' => $milestones,
        ]);
    }

    public function projects(): View
    {
        $projects = PortfolioData::projects();

        return view('projects', [
            'profile' => PortfolioData::profile(),
            'projects' => $projects,
            'categories' => array_values(array_unique(array_column($projects, 'category'))),
        ]);
    }

    public function project(string $slug): View
    {
        $project = PortfolioData::project($slug);

        abort_if($project === null, 404);

        return view('project-detail', [
            'profile' => PortfolioData::profile(),
            'project' => $project,
        ]);
    }
}
