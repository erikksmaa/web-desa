<?php

namespace Tests\Feature;

use App\Models\Agenda;
use App\Models\Banner;
use App\Models\Document;
use App\Models\GalleryAlbum;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\Setting;
use App\Models\VillageOfficial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DemoContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Storage::fake('local');
    }

    public function test_demo_content_fills_public_pages_and_is_removed_completely(): void
    {
        $this->artisan('demo:install')->assertSuccessful();
        $this->artisan('demo:install')->assertFailed();

        foreach (['home', 'news.index', 'agendas.index', 'documents.index', 'gallery.index', 'profile.organization', 'photo-credits'] as $route) {
            $this->get(route($route))->assertOk()->assertSee('Desa Kaliprau');
        }
        $this->get(route('news.show', News::first()->slug))->assertOk();
        $this->get(route('documents.download', Document::first()))->assertOk();
        $this->assertTrue(News::all()->every(fn ($news) => Storage::disk('public')->exists($news->thumbnail)));

        // Reading and downloading must not make a sample look edited.
        $this->travel(1)->hours();
        $this->artisan('demo:remove')->assertSuccessful();
        foreach ([News::class, NewsCategory::class, Agenda::class, Banner::class, GalleryAlbum::class, VillageOfficial::class, Setting::class] as $model) {
            $this->assertDatabaseCount((new $model)->getTable(), 0);
        }
        $this->assertSame([], Storage::disk('public')->allFiles());
        $this->assertSame([], Storage::disk('local')->allFiles());
        $this->artisan('demo:remove')->assertFailed();
    }

    public function test_existing_content_and_settings_are_left_alone(): void
    {
        Setting::create(['key' => 'site.name', 'value' => 'Desa Milik Sendiri', 'type' => 'string', 'group' => 'site']);
        Setting::create(['key' => 'site.tagline', 'value' => 'Website informasi desa', 'type' => 'string', 'group' => 'site']);
        $news = News::factory()->create(['title' => 'Berita sendiri', 'status' => 'published']);
        $head = VillageOfficial::factory()->create(['is_village_head' => true, 'is_active' => true]);

        $this->artisan('demo:install')->assertSuccessful();
        $this->assertSame('Desa Milik Sendiri', Setting::where('key', 'site.name')->value('value'));
        $this->assertSame([$head->id], VillageOfficial::where('is_village_head', true)->pluck('id')->all());

        $this->artisan('demo:remove')->assertSuccessful();
        $this->assertSame([$news->id], News::pluck('id')->all());
        $this->assertSame($news->title, $news->fresh()->title);
        $this->assertSame(['Desa Milik Sendiri', 'Website informasi desa'], Setting::orderBy('id')->pluck('value')->all());
    }

    public function test_samples_edited_by_an_administrator_are_kept(): void
    {
        $this->artisan('demo:install')->assertSuccessful();
        $this->travel(1)->hours();
        $news = News::first();
        $news->update(['title' => 'Sudah saya tulis ulang']);
        $official = VillageOfficial::first();
        $official->update(['name' => 'Nama Asli']);
        Setting::where('key', 'village.phone')->update(['value' => '0812']);

        $this->artisan('demo:remove')->assertSuccessful()
            ->expectsOutputToContain('Sudah saya tulis ulang')->expectsOutputToContain('Nama Asli');
        $this->assertSame([$news->id], News::pluck('id')->all());
        $this->assertSame([$official->id], VillageOfficial::pluck('id')->all());
        $this->assertSame('0812', Setting::where('key', 'village.phone')->value('value'));
        Storage::disk('public')->assertExists($news->thumbnail);
        $this->assertCount(2, Storage::disk('public')->allFiles());
    }

    public function test_seeder_placeholders_are_hidden_and_restored(): void
    {
        $placeholder = News::factory()->create(['title' => 'Rapat (Contoh)', 'content' => 'Data fiktif untuk pengembangan.', 'thumbnail' => null, 'status' => 'published']);
        $withPhoto = News::factory()->create(['title' => 'Panen (Contoh)', 'content' => 'Data fiktif untuk pengembangan.', 'thumbnail' => 'news/own.jpg', 'status' => 'published']);

        $this->artisan('demo:install')->assertSuccessful();
        $this->assertSame('draft', $placeholder->fresh()->status);
        $this->assertSame('published', $withPhoto->fresh()->status);

        $this->artisan('demo:remove')->assertSuccessful();
        $this->assertSame('published', $placeholder->fresh()->status);
        $this->assertTrue($placeholder->updated_at->equalTo($placeholder->fresh()->updated_at));
    }
}
