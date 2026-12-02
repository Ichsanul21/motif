<?php

namespace App\Http\Controllers;

use App\Support\Content;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'title' => __('site.meta.home_title'),
            'description' => __('site.meta.home_description'),
            'hero' => Content::hero(),
            'about' => Content::about(),
            'stats' => Content::stats(),
            'services' => Content::services(),
            'albums' => Content::albums(),
            'testimonials' => Content::testimonials(),
            'clients' => Content::clients(),
            'cities' => Content::activeCities(),
            'contact' => Content::contact(),
        ]);
    }

    public function work()
    {
        return view('pages.work', [
            'title' => __('site.meta.work_title'),
            'description' => __('site.meta.work_description'),
            'albums' => Content::albums(),
            'categories' => Content::categories(),
        ]);
    }

    public function album(string $slug)
    {
        $album = Content::album($slug);

        abort_if($album === null, 404);

        return view('pages.album', [
            'title' => Content::pick($album['title']).' | Motif 27',
            'description' => Content::pick($album['title']).', '.Content::pick($album['city']).'.',
            'album' => $album,
        ]);
    }

    public function services()
    {
        return view('pages.services', [
            'title' => __('site.meta.services_title'),
            'description' => __('site.meta.services_description'),
            'services' => Content::services(),
            'process' => Content::process(),
        ]);
    }

    public function about()
    {
        return view('pages.about', [
            'title' => __('site.meta.about_title'),
            'description' => __('site.meta.about_description'),
            'about' => Content::about(),
            'stats' => Content::stats(),
            'values' => Content::values(),
            'cities' => Content::cities(),
            'process' => Content::process(),
        ]);
    }
}
