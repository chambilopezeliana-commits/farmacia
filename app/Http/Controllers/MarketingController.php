<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\View\View;

class MarketingController extends Controller
{
    public function home(): View
    {
        $posts = BlogPost::published()->latest('published_at')->limit(3)->get();

        return view('marketing.home', compact('posts'));
    }

    public function features(): View
    {
        return view('marketing.features');
    }

    public function pricing(): View
    {
        return view('marketing.pricing');
    }

    public function about(): View
    {
        return view('marketing.about');
    }

    public function partner(): View
    {
        return view('marketing.partner');
    }

    public function contact(): View
    {
        return view('marketing.contact');
    }

    public function faqs(): View
    {
        return view('marketing.faqs');
    }

    public function privacy(): View
    {
        return view('marketing.privacy');
    }

    public function region(string $region): View
    {
        $regionData = collect(config('site.regions'))->firstWhere('slug', $region);

        abort_unless($regionData, 404);

        return view('marketing.region', ['region' => $regionData]);
    }
}
