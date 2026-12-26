<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate(['search' => 'nullable|string|max:255', 'category' => 'nullable|integer']);
        $newsItems = News::published()
            ->with('category:id,name')
            ->when($filters['search'] ?? null, fn ($q, $search) => $q->where(fn ($q) => $q->where('title', 'like', '%'.$search.'%')->orWhere('excerpt', 'like', '%'.$search.'%')->orWhere('content', 'like', '%'.$search.'%')))
            ->when($filters['category'] ?? null, fn ($q, $id) => $q->where('news_category_id', $id))
            ->latest('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        $categories = NewsCategory::whereHas('news', fn ($q) => $q->published())->orderBy('sort_order')->orderBy('name')->pluck('name', 'id');
        $isFiltered = (bool) array_filter($filters);

        $announcements = Announcement::published()->orderByDesc('published_at')->orderByDesc('id')->limit(5)->get();

        return view('public.news.index', compact('newsItems', 'categories', 'isFiltered', 'announcements'));
    }

    public function show(string $slug): View
    {
        $news = News::published()
            ->with('category:id,name')
            ->where('slug', $slug)
            ->firstOrFail();

        News::withoutTimestamps(fn () => $news->increment('views'));
        $news->refresh()->load('category:id,name');

        $relatedNews = News::published()
            ->with('category:id,name')
            ->where('news_category_id', $news->news_category_id)
            ->whereKeyNot($news->id)
            ->latest('published_at')
            ->limit(4)
            ->get();

        return view('public.news.show', compact('news', 'relatedNews'));
    }
}
