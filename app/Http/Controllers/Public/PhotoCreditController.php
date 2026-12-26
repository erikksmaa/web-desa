<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\SiteSettings;
use Illuminate\View\View;

class PhotoCreditController extends Controller
{
    public function __invoke(): View
    {
        $credits = json_decode(Setting::where('key', SiteSettings::DEMO_CREDITS)->value('value') ?? '', true);
        abort_unless($credits, 404);

        return view('public.photo-credits', compact('credits'));
    }
}
