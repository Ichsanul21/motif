<?php

namespace App\Support;

class Albums
{
    public static function categories(): array
    {
        return [
            ['slug' => 'all', 'label' => ['id' => 'Semua', 'en' => 'All']],
            ['slug' => 'corporate-event', 'label' => ['id' => 'Corporate Event', 'en' => 'Corporate Event']],
            ['slug' => 'brand-activation', 'label' => ['id' => 'Brand Activation', 'en' => 'Brand Activation']],
            ['slug' => 'mice', 'label' => ['id' => 'MICE', 'en' => 'MICE']],
            ['slug' => 'internal-gathering', 'label' => ['id' => 'Internal Gathering', 'en' => 'Internal Gathering']],
            ['slug' => 'exhibition-roadshow', 'label' => ['id' => 'Exhibition & Roadshow', 'en' => 'Exhibition & Roadshow']],
        ];
    }

    public static function all(): array
    {
        return [
            [
                'slug' => 'peluncuran-produk-nusantara',
                'title' => ['id' => 'Peluncuran Produk Nusantara', 'en' => 'Nusantara Product Launch'],
                'category' => 'corporate-event',
                'category_label' => ['id' => 'Corporate Event', 'en' => 'Corporate Event'],
                'city' => ['id' => 'Jakarta', 'en' => 'Jakarta'],
                'year' => '2025',
                'photos' => [
                    '/images/albums/peluncuran-produk-nusantara/peluncuran-produk-nusantara-1',
                    '/images/albums/peluncuran-produk-nusantara/peluncuran-produk-nusantara-2',
                    '/images/albums/peluncuran-produk-nusantara/peluncuran-produk-nusantara-3',
                    '/images/albums/peluncuran-produk-nusantara/peluncuran-produk-nusantara-4',
                ],
            ],
            [
                'slug' => 'gathering-karyawan',
                'title' => ['id' => 'Gathering Karyawan', 'en' => 'Employee Gathering'],
                'category' => 'internal-gathering',
                'category_label' => ['id' => 'Internal Gathering', 'en' => 'Internal Gathering'],
                'city' => ['id' => 'Lombok', 'en' => 'Lombok'],
                'year' => '2025',
                'photos' => [
                    '/images/albums/gathering-karyawan/gathering-karyawan-1',
                    '/images/albums/gathering-karyawan/gathering-karyawan-2',
                    '/images/albums/gathering-karyawan/gathering-karyawan-3',
                    '/images/albums/gathering-karyawan/gathering-karyawan-4',
                ],
            ],
            [
                'slug' => 'mice-conference-bali',
                'title' => ['id' => 'MICE Conference Bali', 'en' => 'MICE Conference Bali'],
                'category' => 'mice',
                'category_label' => ['id' => 'MICE & Conference', 'en' => 'MICE & Conference'],
                'city' => ['id' => 'Bali', 'en' => 'Bali'],
                'year' => '2024',
                'photos' => [
                    '/images/albums/mice-conference-bali/mice-conference-bali-1',
                    '/images/albums/mice-conference-bali/mice-conference-bali-2',
                    '/images/albums/mice-conference-bali/mice-conference-bali-3',
                    '/images/albums/mice-conference-bali/mice-conference-bali-4',
                ],
            ],
            [
                'slug' => 'brand-activation-surabaya',
                'title' => ['id' => 'Brand Activation Surabaya', 'en' => 'Brand Activation Surabaya'],
                'category' => 'brand-activation',
                'category_label' => ['id' => 'Brand Activation', 'en' => 'Brand Activation'],
                'city' => ['id' => 'Surabaya', 'en' => 'Surabaya'],
                'year' => '2025',
                'photos' => [
                    '/images/albums/brand-activation-surabaya/brand-activation-surabaya-1',
                    '/images/albums/brand-activation-surabaya/brand-activation-surabaya-2',
                    '/images/albums/brand-activation-surabaya/brand-activation-surabaya-3',
                    '/images/albums/brand-activation-surabaya/brand-activation-surabaya-4',
                ],
            ],
            [
                'slug' => 'roadshow-lima-kota',
                'title' => ['id' => 'Roadshow Lima Kota', 'en' => 'Five-City Roadshow'],
                'category' => 'exhibition-roadshow',
                'category_label' => ['id' => 'Exhibition & Roadshow', 'en' => 'Exhibition & Roadshow'],
                'city' => ['id' => 'Jakarta, Surabaya, Makassar, Balikpapan, Denpasar', 'en' => 'Jakarta, Surabaya, Makassar, Balikpapan, Denpasar'],
                'year' => '2024',
                'photos' => [
                    '/images/albums/roadshow-lima-kota/roadshow-lima-kota-1',
                    '/images/albums/roadshow-lima-kota/roadshow-lima-kota-2',
                    '/images/albums/roadshow-lima-kota/roadshow-lima-kota-3',
                    '/images/albums/roadshow-lima-kota/roadshow-lima-kota-4',
                ],
            ],
            [
                'slug' => 'award-night-makassar',
                'title' => ['id' => 'Award Night Makassar', 'en' => 'Award Night Makassar'],
                'category' => 'corporate-event',
                'category_label' => ['id' => 'Corporate Event', 'en' => 'Corporate Event'],
                'city' => ['id' => 'Makassar', 'en' => 'Makassar'],
                'year' => '2024',
                'photos' => [
                    '/images/albums/award-night-makassar/award-night-makassar-1',
                    '/images/albums/award-night-makassar/award-night-makassar-2',
                    '/images/albums/award-night-makassar/award-night-makassar-3',
                    '/images/albums/award-night-makassar/award-night-makassar-4',
                ],
            ],
        ];
    }

    public static function find(string $slug): ?array
    {
        foreach (self::all() as $album) {
            if ($album['slug'] === $slug) {
                return $album;
            }
        }

        return null;
    }

    public static function gallery(): array
    {
        $items = [];

        foreach (self::all() as $album) {
            foreach ($album['photos'] as $index => $base) {
                $items[] = [
                    'album' => $album['slug'],
                    'title' => $album['title'],
                    'category' => $album['category'],
                    'category_label' => $album['category_label'],
                    'city' => $album['city'],
                    'year' => $album['year'],
                    'base' => $base,
                    'index' => $index + 1,
                ];
            }
        }

        return $items;
    }
}
