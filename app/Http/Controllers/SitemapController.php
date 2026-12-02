<?php

namespace App\Http\Controllers;

use App\Support\Content;

class SitemapController extends Controller
{
    public function __invoke()
    {
        $urls = [];

        foreach (['id' => '', 'en' => 'en/'] as $prefix) {
            $urls[] = ['loc' => url('/'.$prefix), 'priority' => '1.0'];
            $urls[] = ['loc' => url('/'.$prefix.'work'), 'priority' => '0.9'];
            $urls[] = ['loc' => url('/'.$prefix.'services'), 'priority' => '0.8'];
            $urls[] = ['loc' => url('/'.$prefix.'about'), 'priority' => '0.7'];
            $urls[] = ['loc' => url('/'.$prefix.'contact'), 'priority' => '0.7'];

            foreach (Content::albums() as $album) {
                $urls[] = ['loc' => url('/'.$prefix.'work/'.$album['slug']), 'priority' => '0.6'];
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($urls as $url) {
            $xml .= '<url><loc>'.e($url['loc']).'</loc><priority>'.$url['priority'].'</priority></url>';
        }

        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
