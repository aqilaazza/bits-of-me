<?php

namespace App\Support;

use App\Models\Award;
use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\SkillCategory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Memetakan data database ke bentuk array yang dipakai view guest.
 */
class PortfolioData
{
    private const MISSING_MEDIA = 'images/portfolio/__missing__.png';

    public static function profile(): array
    {
        $profile = self::has('profiles') ? Profile::query()->first() : null;

        $socialLinks = [];
        $canonicalLabels = [
            'linkedin' => 'LinkedIn',
            'github' => 'GitHub',
            'whatsapp' => 'WhatsApp',
            'instagram' => 'Instagram',
        ];

        foreach ($profile?->social_links ?? [] as $label => $url) {
            $label = trim((string) $label);
            $url = trim((string) $url);

            if ($label === '' || $url === '') {
                continue;
            }

            $key = strtolower($label);
            $socialLinks[$canonicalLabels[$key] ?? $label] = $url;
        }

        return [
            'full_name' => $profile?->full_name ?? '',
            'headline' => $profile?->headline ?? '',
            'biography' => $profile?->biography ?? '',
            'email' => $profile?->email ?? '',
            'location' => $profile?->location ?? '',
            'whatsapp' => $profile?->whatsapp ?? '',
            'profile_photo' => self::media($profile?->profile_photo),
            'about_image' => self::media($profile?->about_image),
            'about_portrait' => self::media($profile?->about_portrait ?: 'images/portfolio/about-portrait.png'),
            'cv_file' => self::media($profile?->cv_file),
            'social_links' => array_merge(
                ['LinkedIn' => '', 'GitHub' => ''],
                $socialLinks,
            ),
        ];
    }

    public static function skills(): array
    {
        if (! self::has('skill_categories')) {
            return [];
        }

        $query = SkillCategory::query()->orderBy('display_order')->orderBy('name');
        $featured = (clone $query)->where('is_featured', true)->get();
        $categories = $featured->isNotEmpty() ? $featured : $query->get();

        return $categories->map(fn (SkillCategory $category) => [
            'name' => $category->name,
            'description' => $category->description ?? '',
            'tools' => $category->tools_label ?? '',
        ])->all();
    }

    public static function skillGroups(): array
    {
        if (! self::has('skill_categories') || ! self::has('skills')) {
            return [];
        }

        return SkillCategory::query()
            ->with(['skills' => fn ($query) => $query->orderBy('display_order')->orderBy('name')])
            ->orderBy('display_order')
            ->orderBy('name')
            ->get()
            ->map(fn (SkillCategory $category) => [
                'label' => $category->label ?: $category->name,
                'category' => $category->name,
                'description' => $category->description ?? '',
                'skills' => $category->skills->pluck('name')->all(),
            ])->all();
    }

    public static function experiences(): array
    {
        if (! self::has('experiences')) {
            return [];
        }

        return Experience::query()
            ->orderBy('display_order')
            ->orderByDesc('start_date')
            ->get()
            ->map(fn (Experience $experience) => [
                'title' => $experience->title,
                'organization' => $experience->organization,
                'category' => $experience->category,
                'note' => $experience->location ?: null,
                'start_date' => $experience->start_date,
                'end_date' => $experience->end_date,
                'description' => $experience->description ?? '',
                'contributions' => $experience->contributions ?? [],
                'tags' => $experience->tags ?? [],
                'details' => $experience->details ?: null,
                'image' => $experience->image ? self::media($experience->image) : null,
            ])->all();
    }

    public static function certifications(): array
    {
        if (! self::has('certifications')) {
            return [];
        }

        return Certification::query()
            ->orderBy('display_order')
            ->orderByDesc('issue_date')
            ->get()
            ->map(fn (Certification $certification) => self::certificationArray($certification))
            ->all();
    }

    public static function certification(Certification $certification): array
    {
        return self::certificationArray($certification);
    }

    private static function certificationArray(Certification $certification): array
    {
        $file = $certification->certificate_file;
        $extension = $file ? strtolower(pathinfo($file, PATHINFO_EXTENSION)) : '';

        $type = match (true) {
            in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true) => 'image',
            $extension === 'pdf' => 'pdf',
            default => null,
        };

        $certificateFile = $file ? self::media($file) : null;

        if ($certificateFile === self::MISSING_MEDIA) {
            $certificateFile = null;
            $type = null;
        }

        return [
            'id' => $certification->id,
            'title' => $certification->title,
            'issuer' => $certification->issuer,
            'category' => $certification->category,
            'issue_date' => $certification->issue_date,
            'expiry_date' => $certification->expiry_date,
            'credential_id' => $certification->credential_id,
            'credential_url' => $certification->credential_url,
            'description' => $certification->description,
            'image' => self::media($certification->image),
            'certificate_file' => $certificateFile,
            'certificate_type' => $type,
        ];
    }

    public static function awards(): array
    {
        if (! self::has('awards')) {
            return [];
        }

        return Award::query()
            ->orderBy('display_order')
            ->orderByDesc('year')
            ->get()
            ->map(fn (Award $award) => [
                'title' => $award->title,
                'organization' => $award->organizer,
                'badge' => $award->badge,
                'year' => $award->year,
                'description' => $award->description ?? '',
                'image' => $award->image ? self::media($award->image) : null,
            ])->all();
    }

    public static function about(): array
    {
        $profile = self::has('profiles') ? Profile::query()->first() : null;
        $education = self::has('educations')
            ? Education::query()->orderBy('display_order')->orderByDesc('start_date')->first()
            : null;

        return [
            'eyebrow' => 'A Little More About Me',
            'paragraphs' => $profile?->about_paragraphs ?? [],
            'facts' => $profile?->about_facts ?? [],
            'interests' => $profile?->interests ?? [],
            'education' => [
                'degree' => $education?->degree ?: ($education?->major ?? ''),
                'school' => $education?->institution ?? '',
                'logo' => $education?->logo ? self::media($education->logo) : null,
                'major' => $education?->major ?? '',
                'faculty' => $education?->faculty ?? '',
                'gpa' => $education?->gpa !== null ? (float) $education->gpa : null,
                'location' => $education?->location ?? '',
                'period' => self::period($education?->start_date, $education?->end_date),
                'coursework' => $education?->achievements ?? [],
                'activities' => AdminInput::lines($education?->description),
            ],
        ];
    }

    public static function projects(): array
    {
        if (! self::has('projects')) {
            return [];
        }

        return Project::query()
            ->where('status', 'published')
            ->with('detail')
            ->orderBy('display_order')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Project $project) => self::projectArray($project))
            ->all();
    }

    public static function featuredProjects(): array
    {
        $projects = self::projects();
        $featured = array_values(array_filter($projects, fn (array $project) => $project['is_featured']));

        return $featured !== [] ? $featured : array_slice($projects, 0, 3);
    }

    public static function project(string $slug): ?array
    {
        if (! self::has('projects')) {
            return null;
        }

        $project = Project::query()
            ->where('status', 'published')
            ->where('slug', $slug)
            ->with('detail')
            ->first();

        return $project ? self::projectArray($project) : null;
    }

    private static function projectArray(Project $project): array
    {
        $detail = $project->detail;

        return [
            'title' => $project->title,
            'slug' => $project->slug,
            'category' => $project->category,
            'short_description' => $project->short_description ?? '',
            'thumbnail' => self::media($project->thumbnail),
            'tools' => implode(' · ', $project->technologies ?? []),
            'is_featured' => (bool) $project->is_featured,
            'detail' => $detail ? [
                'heading' => $detail->heading,
                'overview' => $detail->overview,
                'role' => $detail->role,
                'timeline' => $detail->timeline,
                'impact' => $detail->impact,
                'problem' => $detail->problem,
                'objectives' => $detail->objectives,
                'solution' => $detail->solution,
                'results' => $detail->results,
            ] : null,
        ];
    }

    private static function period(?Carbon $start, ?Carbon $end): string
    {
        $startYear = $start?->format('Y');
        $endYear = $end?->format('Y');

        if (! $startYear && ! $endYear) {
            return '';
        }

        if ($startYear && ! $endYear) {
            return $startYear.' – Sekarang';
        }

        if (! $startYear) {
            return (string) $endYear;
        }

        return $startYear.' – '.$endYear;
    }

    private static function media(?string $path): string
    {
        if (! $path) {
            return self::MISSING_MEDIA;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        if (file_exists(public_path($path))) {
            return $path;
        }

        if (Storage::disk('public')->exists($path)) {
            return 'storage/'.$path;
        }

        return self::MISSING_MEDIA;
    }

    private static function has(string $table): bool
    {
        static $cache = [];

        return $cache[$table] ??= Schema::hasTable($table);
    }
}
