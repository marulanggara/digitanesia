<?php

namespace Tests\Feature;

use App\Filament\Pages\Login;
use App\Filament\Pages\Settings;
use App\Filament\Resources\ContactMessages\Pages\ManageContactMessages;
use App\Models\ContactMessage;
use App\Models\PageView;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Filament\Actions\Testing\TestAction;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_home_page_shows_seeded_content(): void
    {
        $this->get('/')->assertOk()->assertSee(['Make digital', 'Our services', 'Mobile app development', 'Rentra', 'hello@digitanesia.com'])->assertDontSee('id="tech-stack"', false);
    }

    public function test_project_page_shows_features_and_every_screenshot(): void
    {
        $this->get('/projects/rentra')->assertOk()->assertSee(['Rentra', 'Features', 'Cashier', 'Dashboard', 'Login', 'Tell us about your project']);
        $this->get('/projects/missing')->assertNotFound();
        Project::where('slug', 'rentra')->update(['is_active' => false]);
        $this->get('/projects/rentra')->assertNotFound();
    }

    public function test_home_lists_projects_in_an_index_only_from_four_projects(): void
    {
        $this->get('/')->assertDontSee('All projects');
        foreach (['Alpha', 'Beta', 'Gamma'] as $title) {
            Project::create(['title' => $title, 'sort' => 9]);
        }
        $this->get('/')->assertSee(['All projects', '/projects/alpha', '/projects/gamma']);
        $this->assertSame('alpha-2', Project::create(['title' => 'Alpha'])->slug);
    }

    public function test_contact_form_saves_message(): void
    {
        $data = ['name' => 'Budi Santoso', 'email' => 'budi@example.com', 'message' => 'Halo', 'timeline' => '1–3 months'];
        $this->post('/contact', $data)->assertRedirect()->assertSessionHas('sent');
        $mails = Mail::mailer()->getSymfonyTransport()->messages();
        $this->assertCount(1, $mails);
        $this->assertStringContainsString('hello@digitanesia.com', $mails[0]->getEnvelope()->getRecipients()[0]->getAddress());
        $this->assertDatabaseHas('contact_messages', ['email' => 'budi@example.com', 'name' => 'Budi Santoso', 'timeline' => '1–3 months']);
        $this->post('/contact', [])->assertSessionHasErrors(['name', 'email', 'message']);
        $this->post('/contact', [...$data, 'timeline' => 'Someday'])->assertSessionHasErrors('timeline');
    }

    public function test_tech_stack_is_editable_from_admin(): void
    {
        $this->actingAs(User::factory()->create());
        Livewire::test(Settings::class)->set('data.tech.groups', [['area' => 'Mobile', 'items' => [['name' => 'Flutter']]]])->call('save')->assertHasNoErrors();
        $this->assertSame('Flutter', setting('tech.groups')[0]['items'][0]['name']);
    }

    public function test_admin_pages_open(): void
    {
        $this->actingAs(User::factory()->create());
        ContactMessage::create(['name' => 'A B', 'email' => 'a@b.c', 'message' => 'x']);
        $this->get('/admin')->assertOk()->assertSee(['Pesan belum dibaca', 'Pesan terbaru', 'A B']);
        foreach (['', 'settings', 'services', 'projects', 'process-steps', 'testimonials', 'team-members', 'contact-messages', 'profile'] as $p) {
            $this->get("/admin/$p")->assertOk();
        }
    }

    public function test_settings_page_saves(): void
    {
        $this->actingAs(User::factory()->create());
        Livewire::test(Settings::class)->set('data.site.name', 'Digitanesia Baru')->set('data.social.facebook', 'https://facebook.com/digitanesia')->call('save')->assertHasNoErrors();
        $this->assertSame('Digitanesia Baru', setting('site.name'));
        $this->assertSame('hello@digitanesia.com', setting('contact.email'));
    }

    public function test_messages_can_be_marked_read(): void
    {
        $this->actingAs(User::factory()->create());
        $m = ContactMessage::create(['name' => 'A B', 'email' => 'a@b.c', 'message' => 'x']);
        $open = fn () => Livewire::test(ManageContactMessages::class);

        $open()->mountAction(TestAction::make('view')->table($m));
        $this->assertNotNull($m->fresh()->read_at);

        $open()->callAction(TestAction::make('toggleRead')->table($m));
        $this->assertNull($m->fresh()->read_at);

        $open()->callTableBulkAction('markRead', [$m]);
        $this->assertNotNull($m->fresh()->read_at);
    }

    public function test_admin_logs_in_with_email_or_username_and_password_or_pin(): void
    {
        User::factory()->create(['email' => 'a@b.c', 'username' => 'budi', 'password' => 'secret-pass', 'pin' => '12345678']);

        foreach ([['a@b.c', 'secret-pass'], ['budi', 'secret-pass'], ['a@b.c', '12345678'], ['budi', '12345678']] as [$login, $secret]) {
            Livewire::test(Login::class)->fillForm(['email' => $login, 'password' => $secret])->call('authenticate')->assertHasNoErrors();
            $this->assertAuthenticated();
            auth()->logout();
        }

        Livewire::test(Login::class)->fillForm(['email' => 'budi', 'password' => '87654321'])->call('authenticate')->assertHasErrors(['data.email']);
        $this->assertGuest();
    }

    public function test_visits_are_counted_without_identifying_data(): void
    {
        $ua = 'Mozilla/5.0 (Windows NT 10.0) Chrome/120';
        $this->withHeaders(['User-Agent' => $ua, 'Referer' => 'https://www.google.com/'])->get('/')->assertOk();
        $this->withHeaders(['User-Agent' => $ua])->get('/projects/rentra')->assertOk();
        $this->withHeaders(['User-Agent' => 'Googlebot/2.1'])->get('/')->assertOk();
        $this->withHeaders(['User-Agent' => $ua, 'DNT' => '1'])->get('/')->assertOk();
        $this->withHeaders(['User-Agent' => $ua])->get('/projects/nope')->assertNotFound();

        $this->assertSame(2, PageView::count());
        $this->assertSame('www.google.com', PageView::where('path', '/')->value('referrer'));
        $this->assertSame(1, PageView::distinct('visitor')->count());
        $this->assertStringNotContainsString('127.0.0.1', PageView::first()->visitor);
    }

    public function test_dashboard_shows_visitor_numbers(): void
    {
        PageView::create(['path' => '/', 'device' => 'desktop', 'visitor' => 'a']);
        PageView::create(['path' => '/', 'device' => 'mobile', 'visitor' => 'b', 'referrer' => 'instagram.com']);
        $this->actingAs(User::factory()->create());
        $this->get('/admin')->assertOk()->assertSee(['Pengunjung situs', 'Halaman terpopuler', 'instagram.com']);
    }

    public function test_account_locks_after_ten_failed_logins(): void
    {
        User::factory()->create(['email' => 'a@b.c', 'password' => 'secret-pass']);
        for ($i = 0; $i < 10; $i++) {
            \Illuminate\Support\Facades\RateLimiter::hit('login-fail:1', 900);
        }

        Livewire::test(Login::class)->fillForm(['email' => 'a@b.c', 'password' => 'secret-pass'])->call('authenticate')->assertHasErrors(['data.email']);
        $this->assertGuest();
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get('/')->assertHeader('X-Frame-Options', 'SAMEORIGIN')->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Content-Security-Policy');
        $this->get('/admin/login')->assertHeader('X-Frame-Options', 'SAMEORIGIN')->assertHeaderMissing('Content-Security-Policy');
    }

    public function test_old_page_views_are_pruned(): void
    {
        PageView::create(['path' => '/', 'device' => 'desktop', 'visitor' => 'a', 'created_at' => now()->subDays(401)]);
        PageView::create(['path' => '/', 'device' => 'desktop', 'visitor' => 'b']);
        $this->artisan('model:prune', ['--model' => PageView::class]);
        $this->assertSame(1, PageView::count());
    }
}
