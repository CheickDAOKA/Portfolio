<?php

namespace Tests\Feature;

use App\Models\Journey;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private const CSRF_TOKEN = 'test-csrf-token';

    /**
     * Simule un accès local (APP_ENV=local + IP loopback) avec un jeton CSRF valide.
     */
    private function localClient(): static
    {
        $this->app->detectEnvironment(fn () => 'local');

        return $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])
            ->withSession(['_token' => self::CSRF_TOKEN]);
    }

    public function test_admin_is_blocked_outside_local_environment(): void
    {
        $this->app->detectEnvironment(fn () => 'production');

        $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])
            ->get('/admin/projects')
            ->assertNotFound();
    }

    public function test_admin_is_blocked_for_non_local_ip(): void
    {
        $this->app->detectEnvironment(fn () => 'local');

        $this->withServerVariables(['REMOTE_ADDR' => '8.8.8.8'])
            ->get('/admin/projects')
            ->assertNotFound();
    }

    public function test_admin_cannot_be_reached_with_spoofed_forwarded_for_header(): void
    {
        $this->app->detectEnvironment(fn () => 'local');

        $this->withServerVariables(['REMOTE_ADDR' => '8.8.8.8'])
            ->withHeader('X-Forwarded-For', '127.0.0.1')
            ->get('/admin/projects')
            ->assertNotFound();
    }

    public function test_admin_root_redirects_to_projects_in_local(): void
    {
        $this->localClient()
            ->get('/admin')
            ->assertRedirect('/admin/projects');
    }

    public function test_projects_crud_flow(): void
    {
        // Index vide
        $this->localClient()
            ->get(route('admin.projects.index'))
            ->assertOk()
            ->assertSee('Aucun projet pour le moment');

        // Formulaire de création
        $this->localClient()
            ->get(route('admin.projects.create'))
            ->assertOk()
            ->assertSee('Nouveau projet');

        // Création
        $this->localClient()
            ->post(route('admin.projects.store'), [
                '_token' => self::CSRF_TOKEN,
                'title' => 'Portfolio Laravel',
                'description' => 'Site personnel moderne.',
                'category' => 'Full-Stack',
                'image_url' => 'https://example.com/cover.png',
                'github_url' => 'https://github.com/CheickDAOKA/portfolio',
                'project_url' => 'https://cheickdao.example.com',
                'is_featured' => '1',
            ])
            ->assertRedirect(route('admin.projects.index'))
            ->assertSessionHas('success');

        $project = Project::firstOrFail();
        $this->assertSame('Portfolio Laravel', $project->title);
        $this->assertTrue((bool) $project->is_featured);

        // Formulaire d'édition
        $this->localClient()
            ->get(route('admin.projects.edit', $project))
            ->assertOk()
            ->assertSee('Portfolio Laravel');

        // Mise à jour
        $this->localClient()
            ->put(route('admin.projects.update', $project), [
                '_token' => self::CSRF_TOKEN,
                'title' => 'Portfolio Laravel v2',
                'description' => 'Version mise à jour.',
                'category' => 'Frontend',
                'image_url' => '/images/profile.jpg',
                'github_url' => 'https://github.com/CheickDAOKA/portfolio',
                'project_url' => null,
            ])
            ->assertRedirect(route('admin.projects.index'));

        $project->refresh();
        $this->assertSame('Portfolio Laravel v2', $project->title);
        $this->assertSame('Frontend', $project->category);
        $this->assertFalse((bool) $project->is_featured);

        // Suppression
        $this->localClient()
            ->delete(route('admin.projects.destroy', $project), ['_token' => self::CSRF_TOKEN])
            ->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_project_validation_rejects_unsafe_urls_and_unknown_category(): void
    {
        $this->localClient()
            ->post(route('admin.projects.store'), [
                '_token' => self::CSRF_TOKEN,
                'title' => 'Test XSS',
                'category' => 'Inconnue',
                'image_url' => 'javascript:alert(1)',
                'project_url' => 'javascript:alert(1)',
                'github_url' => 'ftp://example.com/repo',
            ])
            ->assertSessionHasErrors(['category', 'image_url', 'project_url', 'github_url']);

        $this->assertDatabaseCount('projects', 0);
    }

    public function test_project_image_upload_saves_file_and_sets_image_url(): void
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
        $file = UploadedFile::fake()->createWithContent('demo.png', $png);

        $this->localClient()
            ->post(route('admin.projects.store'), [
                '_token' => self::CSRF_TOKEN,
                'title' => 'Projet avec image',
                'category' => 'Mobile',
                'image_file' => $file,
            ])
            ->assertRedirect(route('admin.projects.index'));

        $project = Project::firstOrFail();
        $this->assertStringStartsWith('/images/projects/project_', $project->image_url);

        $savedPath = public_path(ltrim($project->image_url, '/'));
        $this->assertFileExists($savedPath);

        @unlink($savedPath);
    }

    public function test_skills_crud_and_validation(): void
    {
        // Validation
        $this->localClient()
            ->post(route('admin.skills.store'), [
                '_token' => self::CSRF_TOKEN,
                'name' => 'Docker',
                'category' => 'Invalide',
                'proficiency' => 150,
                'icon' => 'fa-docker" onclick="alert(1)',
            ])
            ->assertSessionHasErrors(['category', 'proficiency', 'icon']);

        // Création
        $this->localClient()
            ->post(route('admin.skills.store'), [
                '_token' => self::CSRF_TOKEN,
                'name' => 'Docker',
                'category' => 'Outils & DevOps',
                'proficiency' => 75,
                'icon' => 'fa-brands fa-docker',
            ])
            ->assertRedirect(route('admin.skills.index'));

        $skill = Skill::firstOrFail();
        $this->assertSame('Docker', $skill->name);
        $this->assertSame(75, $skill->proficiency);

        // Index & Édition
        $this->localClient()
            ->get(route('admin.skills.index'))
            ->assertOk()
            ->assertSee('Docker')
            ->assertSee('75%');

        $this->localClient()
            ->get(route('admin.skills.edit', $skill))
            ->assertOk()
            ->assertSee('Modifier la compétence');

        // Mise à jour
        $this->localClient()
            ->put(route('admin.skills.update', $skill), [
                '_token' => self::CSRF_TOKEN,
                'name' => 'Docker Compose',
                'category' => 'Outils & DevOps',
                'proficiency' => 85,
                'icon' => 'fa-brands fa-docker',
            ])
            ->assertRedirect(route('admin.skills.index'));

        $this->assertSame('Docker Compose', $skill->fresh()->name);

        // Suppression
        $this->localClient()
            ->delete(route('admin.skills.destroy', $skill), ['_token' => self::CSRF_TOKEN])
            ->assertRedirect(route('admin.skills.index'));

        $this->assertDatabaseCount('skills', 0);
    }

    public function test_journeys_crud_and_validation(): void
    {
        // Validation
        $this->localClient()
            ->post(route('admin.journeys.store'), [
                '_token' => self::CSRF_TOKEN,
                'title' => '',
                'period' => '',
                'color' => 'invalid-color',
                'icon' => 'invalid-icon',
            ])
            ->assertSessionHasErrors(['title', 'period', 'description', 'color', 'icon']);

        // Création
        $this->localClient()
            ->post(route('admin.journeys.store'), [
                '_token' => self::CSRF_TOKEN,
                'title' => 'Master en Data Science',
                'period' => '2026 - 2027',
                'organization' => 'Université Virtuelle',
                'description' => 'Formation avancée en modélisation statistique et deep learning.',
                'color' => 'teal',
                'icon' => 'academic',
                'sort_order' => 1,
            ])
            ->assertRedirect(route('admin.journeys.index'))
            ->assertSessionHas('success');

        $journey = Journey::firstOrFail();
        $this->assertSame('Master en Data Science', $journey->title);
        $this->assertSame('teal', $journey->color);

        // Index
        $this->localClient()
            ->get(route('admin.journeys.index'))
            ->assertOk()
            ->assertSee('Master en Data Science')
            ->assertSee('2026 - 2027');

        // Formulaire d'édition
        $this->localClient()
            ->get(route('admin.journeys.edit', $journey))
            ->assertOk()
            ->assertSee('Modifier l\'étape');

        // Mise à jour
        $this->localClient()
            ->put(route('admin.journeys.update', $journey), [
                '_token' => self::CSRF_TOKEN,
                'title' => 'Master en IA & Data Science',
                'period' => '2026 - 2028',
                'organization' => 'Université Virtuelle Internationale',
                'description' => 'Formation mise à jour.',
                'color' => 'indigo',
                'icon' => 'bolt',
                'sort_order' => 2,
            ])
            ->assertRedirect(route('admin.journeys.index'));

        $this->assertSame('Master en IA & Data Science', $journey->fresh()->title);
        $this->assertSame('bolt', $journey->fresh()->icon);

        // Suppression
        $this->localClient()
            ->delete(route('admin.journeys.destroy', $journey), ['_token' => self::CSRF_TOKEN])
            ->assertRedirect(route('admin.journeys.index'));

        $this->assertDatabaseCount('journeys', 0);
    }
}
