<?php

namespace App\Http\Controllers;

use App\Support\Content;

class ContactController extends Controller
{
    public function show()
    {
        return view('pages.contact', [
            'title' => __('site.meta.contact_title'),
            'description' => __('site.meta.contact_description'),
            'contact' => Content::contact(),
            'cities' => Content::activeCities(),
            'faqs' => Content::faqs(),
        ]);
    }
}
