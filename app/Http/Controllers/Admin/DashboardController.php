<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Award;
use App\Models\Certification;
use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'projects' => Project::query()->count(),
            'experiences' => Experience::query()->count(),
            'skills' => Skill::query()->count(),
            'certifications' => Certification::query()->count(),
            'awards' => Award::query()->count(),
            'education' => Education::query()->count(),
            'messages' => ContactMessage::query()->where('status', 'new')->count(),
        ];

        $recentMessages = ContactMessage::query()
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentMessages' => $recentMessages,
        ]);
    }
}
