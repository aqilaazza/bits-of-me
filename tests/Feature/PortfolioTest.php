<?php

namespace Tests\Feature;

use App\Models\Award;
use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SkillCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_pages_render_with_empty_database(): void
    {
        foreach (['/', '/about', '/projects', '/skills', '/experience', '/achievements', '/contact'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_home_uses_the_provided_public_images(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('images/home/hero-background.jpeg', false)
            ->assertSee('images/home/business-tech-1.jpeg', false)
            ->assertSee('images/home/business-tech-2.jpeg', false);
    }

    public function test_profile_data_is_shown_from_database(): void
    {
        Profile::query()->create([
            'full_name' => 'Jane Portfolio',
            'headline' => 'Business Analyst',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Jane Portfolio');
    }

    public function test_footer_shows_each_social_link_once_and_skips_empty_entries(): void
    {
        Profile::query()->create([
            'full_name' => 'Jane Portfolio',
            'email' => 'jane@example.com',
            'social_links' => [
                'GitHub' => '',
                'Github' => 'https://github.com/jane',
            ],
        ]);

        $response = $this->get('/about');

        $response->assertOk()
            ->assertSee('https://github.com/jane', false);

        $this->assertSame(1, substr_count(strtolower($response->getContent()), '>github</a>'));
    }

    public function test_about_page_uses_the_about_portrait_from_database(): void
    {
        Profile::query()->create([
            'full_name' => 'Jane Portfolio',
            'about_portrait' => 'images/home/hero-background.jpeg',
        ]);

        $this->get('/about')
            ->assertOk()
            ->assertSee('images/home/hero-background.jpeg', false)
            ->assertDontSee('images/portfolio/about-portrait.png', false);
    }

    public function test_about_page_shows_the_education_logo(): void
    {
        Education::query()->create([
            'institution' => 'Politeknik Negeri Malang',
            'degree' => 'Applied Bachelor of Information Systems',
            'logo' => 'images/home/business-tech-1.jpeg',
        ]);

        $this->get('/about')
            ->assertOk()
            ->assertSee('Politeknik Negeri Malang')
            ->assertSee('images/home/business-tech-1.jpeg', false);
    }

    public function test_about_page_shows_education_details(): void
    {
        Education::query()->create([
            'institution' => 'Politeknik Negeri Malang',
            'degree' => 'Applied Bachelor',
            'major' => 'Business Information Systems',
            'faculty' => 'Information Technology',
            'location' => 'Malang',
            'gpa' => 3.86,
        ]);

        $this->get('/about')
            ->assertOk()
            ->assertSee('Business Information Systems')
            ->assertSee('Information Technology')
            ->assertSee('3.86 / 4.00');
    }

    public function test_published_projects_are_listed_and_drafts_are_hidden(): void
    {
        Project::query()->create([
            'title' => 'DB Project Alpha',
            'slug' => 'db-project-alpha',
            'category' => 'Data Analytics',
            'short_description' => 'A published project.',
            'status' => 'published',
            'is_featured' => true,
        ]);

        Project::query()->create([
            'title' => 'DB Project Draft',
            'slug' => 'db-project-draft',
            'category' => 'Data Analytics',
            'status' => 'draft',
        ]);

        $this->get('/projects')
            ->assertOk()
            ->assertSee('DB Project Alpha')
            ->assertDontSee('DB Project Draft');

        $this->get('/projects/db-project-alpha')
            ->assertOk()
            ->assertSee('DB Project Alpha');

        $this->get('/projects/db-project-draft')->assertNotFound();
        $this->get('/projects/does-not-exist')->assertNotFound();
    }

    public function test_skills_and_experiences_are_shown_from_database(): void
    {
        SkillCategory::query()->create([
            'name' => 'Data Analytics',
            'label' => 'Decision Intelligence',
            'description' => 'Turning data into insight.',
            'display_order' => 1,
        ]);

        Skill::query()->create([
            'name' => 'SQL',
            'category' => 'Data Analytics',
            'display_order' => 1,
        ]);

        Experience::query()->create([
            'title' => 'DB Internship',
            'organization' => 'PT Contoh',
            'category' => 'Internship Experience',
            'start_date' => '2025-01-01',
        ]);

        $this->get('/skills')
            ->assertOk()
            ->assertSee('Decision Intelligence')
            ->assertSee('SQL');

        $this->get('/experience')
            ->assertOk()
            ->assertSee('DB Internship')
            ->assertSee('Internship Experience');
    }

    public function test_about_page_shows_experience_images(): void
    {
        Experience::query()->create([
            'title' => 'DB Internship',
            'organization' => 'PT Contoh',
            'category' => 'Internship Experience',
            'start_date' => '2025-01-01',
            'image' => 'images/home/hero-background.jpeg',
        ]);

        $this->get('/about')
            ->assertOk()
            ->assertSee('DB Internship')
            ->assertSee('images/home/hero-background.jpeg', false);
    }

    public function test_about_page_shows_milestone_images(): void
    {
        Award::query()->create([
            'title' => 'DB Award',
            'organizer' => 'DB Organizer',
            'badge' => 'Winner',
            'year' => 2025,
            'description' => 'Awarded for something.',
            'image' => 'images/home/business-tech-1.jpeg',
        ]);

        Certification::query()->create([
            'title' => 'DB Certification',
            'issuer' => 'DB Institute',
            'issue_date' => '2025-05-01',
            'image' => 'images/home/business-tech-2.jpeg',
        ]);

        $this->get('/about')
            ->assertOk()
            ->assertSee('DB Award')
            ->assertSee('images/home/business-tech-1.jpeg', false)
            ->assertSee('DB Certification')
            ->assertSee('images/home/business-tech-2.jpeg', false);
    }

    public function test_achievements_are_shown_from_database(): void
    {
        Award::query()->create([
            'title' => 'DB Award',
            'organizer' => 'DB Organizer',
            'badge' => 'Winner',
            'year' => 2025,
            'description' => 'Awarded for something.',
        ]);

        Certification::query()->create([
            'title' => 'DB Certification',
            'issuer' => 'DB Institute',
            'issue_date' => '2025-05-01',
        ]);

        $this->get('/achievements')
            ->assertOk()
            ->assertSee('DB Award')
            ->assertSee('DB Certification');
    }

    public function test_certificate_card_links_to_detail_and_image_is_shown_inline(): void
    {
        Storage::fake('public');

        $path = 'certifications/documents/cert.png';
        Storage::disk('public')->put($path, 'fake-image');

        $certification = Certification::query()->create([
            'title' => 'Inline Certificate',
            'issuer' => 'Test Institute',
            'issue_date' => '2025-05-01',
            'certificate_file' => $path,
        ]);

        $this->get('/achievements')
            ->assertOk()
            ->assertSee(route('certificates.show', $certification), false);

        $this->get(route('certificates.show', $certification))
            ->assertOk()
            ->assertSee('Inline Certificate')
            ->assertSee('storage/'.$path, false);
    }

    public function test_certificate_detail_embeds_pdf(): void
    {
        Storage::fake('public');

        $path = 'certifications/documents/cert.pdf';
        Storage::disk('public')->put($path, '%PDF-1.4');

        $certification = Certification::query()->create([
            'title' => 'PDF Certificate',
            'issuer' => 'Test Institute',
            'issue_date' => '2025-05-01',
            'certificate_file' => $path,
        ]);

        $this->get(route('certificates.show', $certification))
            ->assertOk()
            ->assertSee('application/pdf', false)
            ->assertSee('storage/'.$path, false);
    }

    public function test_certificate_detail_without_file_shows_message(): void
    {
        $certification = Certification::query()->create([
            'title' => 'Empty Certificate',
            'issuer' => 'Test Institute',
            'issue_date' => '2025-05-01',
        ]);

        $this->get(route('certificates.show', $certification))
            ->assertOk()
            ->assertSee('File sertifikat belum diunggah.');
    }

    public function test_unknown_certificate_returns_not_found(): void
    {
        $this->get('/achievements/certificates/99999')->assertNotFound();
    }

    public function test_contact_form_stores_a_message(): void
    {
        $this->post('/contact', [
            'name' => 'Tester',
            'email' => 'tester@example.com',
            'subject' => 'Hello',
            'message' => 'This is a valid message from the test suite.',
        ])->assertRedirect();

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'tester@example.com',
            'status' => 'new',
        ]);
    }

    public function test_contact_form_validates_input(): void
    {
        $this->post('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'message' => '',
        ])->assertSessionHasErrors(['name', 'email', 'message']);
    }
}
