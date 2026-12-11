<?php

namespace Tests\Feature;

use App\Filament\Pages\SiteSettings;
use App\Filament\Resources\SectionResource\Pages\EditSection;
use App\Models\BriefingRequest;
use App\Models\Faq;
use App\Models\Section;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContentSeeder::class);
    }

    public function test_home_page_renders_every_section_from_the_database(): void
    {
        $response = $this->get('/')->assertOk();

        foreach (Section::all() as $section) {
            $response->assertSee('id="'.$section->key.'"', false);
        }
        $response->assertSee('An entire engineering department, living quietly on your laptop.');
    }

    public function test_content_edits_and_hidden_sections_show_on_the_site(): void
    {
        Faq::first()->update(['question' => 'Edited question?']);
        Section::where('key', 'status')->update(['is_visible' => false]);

        $this->get('/')->assertSee('Edited question?')->assertDontSee('id="status"', false);
    }

    public function test_briefing_form_is_saved(): void
    {
        $this->post('/briefing', ['name' => 'Ada', 'email' => 'ada@example.com', 'team_size' => 'Just me', 'first_task' => 'Fix deploys'])
            ->assertRedirect()->assertSessionHas('briefing_sent');

        $this->assertDatabaseHas('briefing_requests', ['email' => 'ada@example.com', 'status' => 'new']);
    }

    public function test_an_autofilled_website_field_does_not_block_a_real_request(): void
    {
        $this->post('/briefing', ['name' => 'Ada', 'email' => 'ada@example.com', 'website' => 'https://ada.dev']);

        $this->assertSame(1, BriefingRequest::count());
    }

    public function test_briefing_form_validates_and_ignores_bots(): void
    {
        $this->post('/briefing', ['name' => '', 'email' => 'nope'])->assertSessionHasErrorsIn('briefing', ['name', 'email']);
        $this->post('/briefing', ['name' => 'Bot', 'email' => 'bot@example.com', 'nest_hp_check' => 'spam']);

        $this->assertSame(0, BriefingRequest::count());
    }

    public function test_admin_requires_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_every_admin_screen_opens(): void
    {
        $this->actingAs(User::factory()->create());
        BriefingRequest::create(['name' => 'Ada', 'email' => 'ada@example.com']);

        foreach (['', '/sections', '/capabilities', '/principles', '/safeguards', '/architecture-layers', '/comparison-rows',
            '/status-items', '/faqs', '/sources', '/briefing-requests', '/users', '/site-settings'] as $path) {
            $this->get('/admin'.$path)->assertOk();
        }

        foreach (Section::all() as $section) {
            $this->get("/admin/sections/{$section->id}/edit")->assertOk();
        }
    }

    public function test_admin_can_save_a_section_and_keep_its_other_settings(): void
    {
        $this->actingAs(User::factory()->create());
        $value = Section::where('key', 'value')->first();

        Livewire::test(EditSection::class, ['record' => $value->getRouteKey()])
            ->fillForm(['title' => 'Count it yourself.', 'extra.default_devs' => 12])
            ->call('save')
            ->assertHasNoFormErrors();

        $value->refresh();
        $this->assertSame('Count it yourself.', $value->title);
        $this->assertEquals(12, $value->x('default_devs'));
        $this->assertEquals(17.3, $value->x('hours_per_week'));
        $this->get('/')->assertSee('Count it yourself.');
    }

    public function test_admin_can_save_site_settings(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(SiteSettings::class)
            ->fillForm(['site_title' => 'NEST, refined', 'footer_credit' => 'Made with care.'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/')->assertSee('<title>NEST, refined</title>', false)->assertSee('Made with care.');
    }
}
