<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\NewsCategory;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_root_leads_to_login_or_dashboard(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->actingAs(User::factory()->create())->get('/admin')->assertRedirect('/admin/dashboard');
    }

    public function test_login_returns_to_the_requested_admin_page(): void
    {
        $user = User::factory()->create();
        $this->get(route('admin.news.index'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.login.store'), ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('admin.news.index'));
    }

    public function test_malformed_filters_are_rejected_instead_of_failing(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (['admin.news.index', 'admin.news-categories.index', 'admin.document-categories.index', 'admin.users.index', 'news.index'] as $route) {
            $this->get(route($route, ['search' => ['x']]))->assertRedirect()->assertSessionHasErrors('search');
        }
    }

    public function test_public_news_can_be_searched_and_filtered(): void
    {
        [$first, $second] = NewsCategory::factory()->count(2)->create();
        $published = ['status' => 'published', 'published_at' => now()->subDay()];
        News::factory()->create([...$published, 'news_category_id' => $first->id, 'title' => 'Panen raya']);
        News::factory()->create([...$published, 'news_category_id' => $second->id, 'title' => 'Kerja bakti']);
        News::factory()->create(['status' => 'draft', 'news_category_id' => $first->id, 'title' => 'Panen rahasia']);

        $this->get(route('news.index', ['search' => 'panen']))->assertOk()->assertViewHas('newsItems', fn ($items) => $items->pluck('title')->all() === ['Panen raya'])->assertDontSeeText('Panen rahasia');
        $this->get(route('news.index', ['category' => $second->id]))->assertOk()->assertViewHas('newsItems', fn ($items) => $items->pluck('title')->all() === ['Kerja bakti']);
        $this->get(route('news.index', ['search' => 'tidak ada']))->assertOk()->assertSeeText('Berita tidak ditemukan');
    }

    public function test_reading_news_does_not_change_its_modification_date(): void
    {
        $news = News::factory()->create(['status' => 'published', 'published_at' => now()->subDay(), 'updated_at' => now()->subDay()]);
        $before = $news->fresh()->updated_at;
        $this->get(route('news.show', $news->slug))->assertOk();
        $this->assertSame(1, $news->fresh()->views);
        $this->assertTrue($before->equalTo($news->fresh()->updated_at));
    }

    public function test_responses_carry_security_headers_and_share_metadata(): void
    {
        Setting::create(['key' => 'site.name', 'value' => 'Desa Uji', 'type' => 'string', 'group' => 'site']);
        $news = News::factory()->create(['title' => 'Kabar "penting"', 'status' => 'published', 'published_at' => now()->subDay()]);
        $this->get(route('news.show', $news->slug))->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertSee('<title>Kabar &quot;penting&quot; — Desa Uji</title>', false)
            ->assertSee('<meta property="og:type" content="article">', false);
    }

    public function test_error_page_is_in_indonesian(): void
    {
        $this->get('/tidak-ada')->assertNotFound()->assertSeeText('Halaman tidak ditemukan');
    }
}
