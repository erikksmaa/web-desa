<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreNewsRequest;
use App\Http\Requests\Admin\UpdateNewsRequest;
use App\Models\News;
use App\Models\NewsCategory;
use App\Support\FileUploads;
use App\Support\PublicationDate;
use App\Support\UniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['search' => 'nullable|string|max:255', 'status' => 'nullable|in:draft,published', 'category' => 'nullable|integer']);
        $newsItems = News::query()
            ->with('category:id,name')
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $builder) use ($search): void {
                    $builder->where('title', 'like', '%'.$search.'%')
                        ->orWhere('excerpt', 'like', '%'.$search.'%')
                        ->orWhereHas('category', fn (Builder $category) => $category->where('name', 'like', '%'.$search.'%'));
                });
            })
            ->when($filters['status'] ?? null, fn (Builder $query, string $status): Builder => $query->where('status', $status))
            ->when($filters['category'] ?? null, fn (Builder $query, string $category): Builder => $query->where('news_category_id', $category))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $categories = NewsCategory::query()->orderBy('sort_order')->orderBy('name')->get(['id', 'name']);

        return view('admin.news.index', compact('newsItems', 'categories'));
    }

    public function create(): View
    {
        return view('admin.news.create', ['categories' => $this->categoryOptions()]);
    }

    public function store(StoreNewsRequest $request): RedirectResponse
    {
        $this->persist($request, new News(['user_id' => $request->user()->id]));

        return to_route('admin.news.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.edit', [
            'news' => $news,
            'categories' => $this->categoryOptions($news->news_category_id),
        ]);
    }

    public function update(UpdateNewsRequest $request, News $news): RedirectResponse
    {
        $this->persist($request, $news);

        return to_route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $news->delete();

        return to_route('admin.news.index')->with('success', 'Berita berhasil dihapus.');
    }

    private function categoryOptions(?int $currentCategoryId = null): Collection
    {
        return NewsCategory::query()
            ->where(function (Builder $query) use ($currentCategoryId): void {
                $query->where('is_active', true)
                    ->when($currentCategoryId, fn (Builder $builder): Builder => $builder->orWhereKey($currentCategoryId));
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->pluck('name', 'id');
    }

    private function persist(StoreNewsRequest $request, News $news): void
    {
        $data = $request->safe()->except('thumbnail');
        $data['published_at'] = PublicationDate::resolve($data, $news->published_at);
        if (! $news->exists || $data['title'] !== $news->title) {
            $data['slug'] = UniqueSlug::generate(News::withTrashed(), $data['title'], $news->id);
        }
        $old = $news->thumbnail;
        $new = null;

        try {
            if ($file = $request->file('thumbnail')) {
                $new = FileUploads::store($file, 'public', 'news/thumbnails', 'thumbnail');
                $data['thumbnail'] = $new;
            }
            DB::transaction(fn () => $news->fill($data)->save());
        } catch (Throwable $exception) {
            FileUploads::remove('public', [$new]);

            throw $exception;
        }

        if ($new) {
            FileUploads::remove('public', [$old]);
        }
    }
}
