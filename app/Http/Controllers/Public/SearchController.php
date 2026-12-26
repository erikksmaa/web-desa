<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\SiteSearch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SearchController extends Controller
{
    private const PREVIEW = 4;

    public function index(Request $request): View
    {
        $data = $request->validate([
            'q' => 'nullable|string|max:100',
            'jenis' => ['nullable', Rule::in(array_keys(SiteSearch::TYPES))],
        ]);
        $term = Str::squish($data['q'] ?? '');
        $type = $data['jenis'] ?? null;
        $isSearching = mb_strlen($term) >= SiteSearch::MIN_LENGTH;
        $groups = [];
        $counts = [];
        $paginator = null;

        if ($isSearching) {
            foreach (array_keys(SiteSearch::TYPES) as $key) {
                $counts[$key] = SiteSearch::query($key, $term)->count();
                if ($counts[$key] === 0 || ($type && $type !== $key)) {
                    continue;
                }
                $items = $type
                    ? $paginator = SiteSearch::query($key, $term)->paginate(10)->withQueryString()
                    : SiteSearch::query($key, $term)->limit(self::PREVIEW)->get();
                $groups[$key] = $items->map(fn ($item) => SiteSearch::result($key, $item, $term));
            }
        }
        $pages = $isSearching && ! $type ? SiteSearch::pages($term) : [];

        return view('public.search', compact('term', 'type', 'isSearching', 'groups', 'counts', 'pages', 'paginator'));
    }

    public function suggest(Request $request): JsonResponse
    {
        $term = Str::squish($request->validate(['q' => 'required|string|max:100'])['q']);
        if (mb_strlen($term) < SiteSearch::MIN_LENGTH) {
            return response()->json(['groups' => []]);
        }

        $groups = [];
        if ($pages = SiteSearch::pages($term)) {
            $groups[] = ['label' => 'Halaman', 'items' => array_slice($pages, 0, 3)];
        }
        foreach (SiteSearch::TYPES as $key => [$label]) {
            $items = SiteSearch::query($key, $term)->limit(3)->get()
                ->map(fn ($item) => array_intersect_key(SiteSearch::result($key, $item, $term), array_flip(['title', 'url', 'meta'])));
            if ($items->isNotEmpty()) {
                $groups[] = ['label' => $label, 'items' => $items->values()];
            }
        }

        return response()->json(['groups' => $groups]);
    }
}
