<?php

namespace Tests\Feature;

use App\Mail\ContactMessageCreated;
use App\Models\Journey;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class PortfolioAndContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_sets_security_headers_and_renders_dynamic_content(): void
    {
        Project::create([
            'title' => 'Application Faso Tourisme',
            'description' => 'Découverte touristique.',
            'category' => 'Mobile',
            'is_featured' => true,
        ]);

        Skill::create([
            'name' => 'Laravel',
            'category' => 'Backend',
            'proficiency' => 90,
        ]);

        Journey::create([
            'title' => 'Étape 2',
            'period' => '2025',
            'organization' => 'Org B',
            'description' => 'Deuxième étape.',
            'color' => 'indigo',
            'icon' => 'bolt',
            'sort_order' => 2,
        ]);

        Journey::create([
            'title' => 'Étape 1',
            'period' => '2026',
            'organization' => 'Org A',
            'description' => 'Première étape.',
            'color' => 'blue',
            'icon' => 'briefcase',
            'sort_order' => 1,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()')
            ->assertSee('Application Faso Tourisme')
            ->assertSee('Laravel')
            ->assertSeeInOrder(['Étape 1', 'Étape 2']);
    }

    public function test_projects_livewire_filter_works_and_ignores_unknown_category(): void
    {
        Project::create(['title' => 'App Mobile', 'category' => 'Mobile']);
        Project::create(['title' => 'Site Web', 'category' => 'Full-Stack']);

        Livewire::test('projects-section')
            ->assertSee('App Mobile')
            ->assertSee('Site Web')
            ->call('setFilter', 'Mobile')
            ->assertSet('filter', 'Mobile')
            ->assertSee('App Mobile')
            ->assertDontSee('Site Web')
            ->call('setFilter', 'CategorieInconnue')
            ->assertSet('filter', 'Mobile');
    }

    public function test_contact_form_stores_message_and_sends_email(): void
    {
        Mail::fake();

        $response = $this->post(route('contact.submit'), [
            'name' => 'Aminata Diallo',
            'email' => 'aminata@example.com',
            'message' => 'Bonjour, je souhaite discuter d\'un projet Laravel.',
        ]);

        $response->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Aminata Diallo',
            'email' => 'aminata@example.com',
        ]);

        Mail::assertSent(ContactMessageCreated::class, function (ContactMessageCreated $mail) {
            return $mail->hasTo('daocheick383@gmail.com')
                && $mail->contactMessage->email === 'aminata@example.com';
        });
    }

    public function test_contact_form_validation_rejects_invalid_and_oversized_payload(): void
    {
        Mail::fake();

        $this->post(route('contact.submit'), [
            'name' => '',
            'email' => 'pas-un-email',
            'message' => str_repeat('a', 5001),
        ])->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }

    public function test_contact_form_honeypot_silently_drops_bot_submissions(): void
    {
        Mail::fake();

        $this->post(route('contact.submit'), [
            'website' => 'https://spam-bot.example.com',
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'message' => 'Spam message',
        ])->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }

    public function test_contact_form_hides_internal_mail_exception_from_user(): void
    {
        Mail::shouldReceive('to')
            ->once()
            ->andThrow(new \RuntimeException('SMTP secret credentials leaked'));

        $response = $this->post(route('contact.submit'), [
            'name' => 'Jean',
            'email' => 'jean@example.com',
            'message' => 'Test erreur mail.',
        ]);

        $response->assertRedirect()
            ->assertSessionHas('error');

        $error = session('error');
        $this->assertStringNotContainsString('SMTP secret credentials leaked', $error);
    }

    public function test_contact_form_is_rate_limited(): void
    {
        Mail::fake();

        $payload = [
            'name' => 'Testeur',
            'email' => 'testeur@example.com',
            'message' => 'Message de test.',
        ];

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('contact.submit'), $payload)->assertRedirect();
        }

        $this->post(route('contact.submit'), $payload)->assertTooManyRequests();
    }

    public function test_rate_limit_is_per_visitor_behind_proxy(): void
    {
        Mail::fake();

        $payload = [
            'name' => 'Testeur',
            'email' => 'testeur@example.com',
            'message' => 'Message de test.',
        ];

        // Même proxy (REMOTE_ADDR), visiteur A épuise sa limite
        for ($i = 0; $i < 5; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.1'])
                ->withHeader('X-Forwarded-For', '41.0.0.1')
                ->post(route('contact.submit'), $payload)
                ->assertRedirect();
        }

        // Visiteur B derrière le même proxy n'est pas bloqué
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.1'])
            ->withHeader('X-Forwarded-For', '41.0.0.2')
            ->post(route('contact.submit'), $payload)
            ->assertRedirect();
    }
}
