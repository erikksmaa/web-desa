<?php

namespace Tests\Feature;

use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\Document;
use App\Models\News;
use App\Models\VillageOfficial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_covers_every_module_and_hides_unpublished_content(): void
    {
        News::factory()->create(['title' => 'Kabar melati', 'status' => 'published', 'published_at' => now()->subDay()]);
        News::factory()->create(['title' => 'Draf melati', 'status' => 'draft']);
        News::factory()->create(['title' => 'Nanti melati', 'status' => 'published', 'published_at' => now()->addDay()]);
        Announcement::factory()->create(['title' => 'Lelang melati', 'status' => 'published', 'published_at' => now()->subDay(), 'expires_at' => null]);
        Announcement::factory()->create(['title' => 'Kedaluwarsa melati', 'status' => 'published', 'published_at' => now()->subWeek(), 'expires_at' => now()->subDay()]);
        Agenda::factory()->create(['title' => 'Panen melati', 'status' => 'published']);
        Document::factory()->create(['title' => 'Panduan melati', 'status' => 'published', 'published_at' => now()->subDay()]);
        VillageOfficial::factory()->create(['name' => 'Melati Contoh', 'is_active' => true]);
        VillageOfficial::factory()->create(['name' => 'Melati Lama', 'is_active' => false]);

        $this->get(route('search', ['q' => 'melati']))->assertOk()
            ->assertSee(['Kabar melati', 'Lelang melati', 'Panen melati', 'Panduan melati', 'Melati Contoh'])
            ->assertDontSee(['Draf melati', 'Nanti melati', 'Kedaluwarsa melati', 'Melati Lama']);
        $this->getJson(route('search.suggest', ['q' => 'melati']))->assertOk()
            ->assertJsonCount(5, 'groups')->assertJsonMissing(['title' => 'Draf melati']);
    }

    public function test_type_filter_paginates_one_module(): void
    {
        News::factory()->count(11)->sequence(fn ($sequence) => ['title' => 'Sawah '.$sequence->index])
            ->create(['status' => 'published', 'published_at' => now()->subDay()]);
        Agenda::factory()->create(['title' => 'Rapat sawah', 'status' => 'published']);

        $this->get(route('search', ['q' => 'sawah', 'jenis' => 'berita']))->assertOk()
            ->assertViewHas('paginator', fn ($paginator) => $paginator->total() === 11 && $paginator->count() === 10)
            ->assertDontSee('Rapat sawah');
        $this->get(route('search', ['q' => 'sawah', 'jenis' => 'rahasia']))->assertSessionHasErrors('jenis');
    }

    public function test_wildcards_are_literal_and_terms_are_escaped(): void
    {
        News::factory()->create(['title' => 'Diskon 50% pupuk', 'content' => 'Isi', 'excerpt' => 'Isi', 'status' => 'published', 'published_at' => now()->subDay()]);
        News::factory()->create(['title' => 'Harga 500 rupiah', 'content' => 'Isi', 'excerpt' => 'Isi', 'status' => 'published', 'published_at' => now()->subDay()]);

        $this->get(route('search', ['q' => '50%']))->assertViewHas('counts', fn ($counts) => $counts['berita'] === 1);
        $this->get(route('search', ['q' => '__']))->assertViewHas('counts', fn ($counts) => array_sum($counts) === 0);
        $this->get(route('search', ['q' => '<script>alert(1)</script>']))->assertOk()
            ->assertSee('Tidak ada hasil')->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_short_or_empty_terms_do_not_search(): void
    {
        News::factory()->create(['status' => 'published', 'published_at' => now()->subDay()]);

        $this->get(route('search'))->assertOk()->assertViewHas('isSearching', false);
        $this->get(route('search', ['q' => 'a']))->assertOk()->assertSee('Ketik sedikitnya 2 huruf');
        $this->getJson(route('search.suggest', ['q' => 'a']))->assertExactJson(['groups' => []]);
        $this->getJson(route('search.suggest', ['q' => 'visi']))->assertJsonPath('groups.0.label', 'Halaman');
    }
}
