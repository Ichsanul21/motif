<?php

namespace App\Support;

class Content
{
    public static function locale(): string
    {
        return app()->getLocale() === 'en' ? 'en' : 'id';
    }

    /**
     * Pick a localized value from an ['id' => ..., 'en' => ...] array.
     */
    public static function pick(array $value, ?string $locale = null): mixed
    {
        $locale ??= self::locale();

        return $value[$locale] ?? $value['id'] ?? reset($value);
    }

    public static function nav(): array
    {
        return [
            ['route' => 'work', 'label' => ['id' => 'Portofolio', 'en' => 'Portfolio']],
            ['route' => 'services', 'label' => ['id' => 'Layanan', 'en' => 'Services']],
            ['route' => 'about', 'label' => ['id' => 'Tentang', 'en' => 'About']],
            ['route' => 'contact', 'label' => ['id' => 'Kontak', 'en' => 'Contact']],
        ];
    }

    public static function hero(): array
    {
        return [
            'eyebrow' => ['id' => 'Partner event kreatif, Indonesia', 'en' => 'Creative event partner, Indonesia'],
            'title' => ['id' => 'Setiap momen punya', 'en' => 'Every moment has a'],
            'accent' => ['id' => 'motif.', 'en' => 'pattern.'],
            'lead' => [
                'id' => 'Kami merancang dan memproduksi event korporat di seluruh Indonesia. Satu tim menangani konsep, produksi, dan laporan, dengan standar kerja yang sama di setiap kota.',
                'en' => 'We design and produce corporate events across Indonesia. One team handles concept, production, and reporting, with the same standard of work in every city.',
            ],
            'media_label' => ['id' => 'Cuplikan acara', 'en' => 'Event footage'],
            'media_note' => ['id' => 'Video', 'en' => 'Video'],
            'video' => '/video/hero.mp4',
            'poster' => '/video/hero-poster.jpg',
            'scroll' => ['id' => 'Gulir untuk melihat', 'en' => 'Scroll to explore'],
        ];
    }

    public static function marquee(): array
    {
        return [
            ['id' => 'Corporate Event', 'en' => 'Corporate Event'],
            ['id' => 'Brand Activation', 'en' => 'Brand Activation'],
            ['id' => 'MICE & Conference', 'en' => 'MICE & Conference'],
            ['id' => 'Internal Gathering', 'en' => 'Internal Gathering'],
            ['id' => 'Exhibition & Roadshow', 'en' => 'Exhibition & Roadshow'],
            ['id' => 'Destination Event', 'en' => 'Destination Event'],
        ];
    }

    public static function about(): array
    {
        return [
            'title' => ['id' => 'Kami tidak mulai dari nol. Kami mulai dari', 'en' => 'We do not start from zero. We start from'],
            'accent' => ['id' => 'alasan.', 'en' => 'the reason.'],
            'paragraphs' => [
                [
                    'id' => 'Motif 27 bekerja di seluruh Indonesia. Kami menggabungkan strategi, kreativitas, dan produksi di bawah satu tim. Tidak ada ide yang diserahkan ke pihak lain tanpa kendali.',
                    'en' => 'Motif 27 works across Indonesia. We keep strategy, creative, and production under one team. No idea is handed off to anyone else without control.',
                ],
                [
                    'id' => 'Kami percaya acara yang baik selalu punya alasan: sesuatu yang harus dipahami, dirasakan, lalu diingat.',
                    'en' => 'We believe a good event always has a reason: something to understand, to feel, and to remember.',
                ],
            ],
            'photo_caption' => ['id' => 'Tim & lapangan', 'en' => 'Team & field'],
            'photos' => [
                '/images/albums/gathering-karyawan/gathering-karyawan-2',
                '/images/albums/mice-conference-bali/mice-conference-bali-2',
                '/images/albums/award-night-makassar/award-night-makassar-1',
            ],
        ];
    }

    public static function stats(): array
    {
        return [
            ['value' => '120', 'suffix' => '+', 'label' => ['id' => 'Event terlaksana', 'en' => 'Events delivered']],
            ['value' => '24', 'suffix' => '', 'label' => ['id' => 'Kota terjangkau', 'en' => 'Cities reached']],
            ['value' => '8', 'suffix' => '', 'label' => ['id' => 'Tahun', 'en' => 'Years']],
            ['value' => '60', 'suffix' => 'K+', 'label' => ['id' => 'Peserta', 'en' => 'Attendees']],
        ];
    }

    public static function values(): array
    {
        return [
            [
                'number' => '01',
                'title' => ['id' => 'Alasan sebelum dekorasi', 'en' => 'Reason before decoration'],
                'body' => [
                    'id' => 'Setiap keputusan kreatif harus menjawab satu pertanyaan: apa yang harus berubah setelah acara ini selesai?',
                    'en' => 'Every creative decision answers one question: what should change once this event is over?',
                ],
            ],
            [
                'number' => '02',
                'title' => ['id' => 'Presisi di lapangan', 'en' => 'Precision on the ground'],
                'body' => [
                    'id' => 'Rencana yang baik tetap butuh kru yang tenang. Kami menjaga detail kecil karena di situlah acara terasa berbeda.',
                    'en' => 'A good plan still needs a calm crew. We protect the small details because that is where an event feels different.',
                ],
            ],
            [
                'number' => '03',
                'title' => ['id' => 'Transparan soal angka', 'en' => 'Transparent about numbers'],
                'body' => [
                    'id' => 'Kehadiran, jangkauan, kepuasan, dan biaya kami laporkan apa adanya, bukan hanya yang terlihat bagus.',
                    'en' => 'Attendance, reach, satisfaction, and cost are reported as they are, not only what looks good.',
                ],
            ],
        ];
    }

    public static function process(): array
    {
        return [
            ['number' => '01', 'title' => ['id' => 'Dengar', 'en' => 'Listen'], 'body' => ['id' => 'Tujuan bisnis, audiens, batasan anggaran, dan hal yang tidak boleh salah.', 'en' => 'Business goals, audience, budget limits, and what must not go wrong.']],
            ['number' => '02', 'title' => ['id' => 'Rangka', 'en' => 'Frame'], 'body' => ['id' => 'Satu ide besar yang bisa dijelaskan dalam satu kalimat.', 'en' => 'One big idea that can be explained in a single sentence.']],
            ['number' => '03', 'title' => ['id' => 'Rancang', 'en' => 'Design'], 'body' => ['id' => 'Alur pengalaman, panggung, visual, dan momen yang diingat.', 'en' => 'Experience flow, stage, visuals, and the moments people remember.']],
            ['number' => '04', 'title' => ['id' => 'Produksi', 'en' => 'Produce'], 'body' => ['id' => 'Kru, vendor, izin, jadwal, dan rencana cadangan di setiap titik.', 'en' => 'Crew, vendors, permits, schedules, and a fallback at every point.']],
            ['number' => '05', 'title' => ['id' => 'Laporkan', 'en' => 'Report'], 'body' => ['id' => 'Angka, pembelajaran, dan rekomendasi untuk acara berikutnya.', 'en' => 'Numbers, learnings, and recommendations for the next event.']],
        ];
    }

    public static function services(): array
    {
        return [
            [
                'slug' => 'corporate-event',
                'title' => ['id' => 'Corporate Event & Launch', 'en' => 'Corporate Event & Launch'],
                'tagline' => ['id' => 'Momen yang menggerakkan bisnis.', 'en' => 'Moments that move business.'],
                'description' => [
                    'id' => 'Peluncuran produk, townhall, award night, dan perayaan perusahaan yang harus terasa sebesar tujuannya.',
                    'en' => 'Product launches, town halls, award nights, and company celebrations that need to feel as big as their purpose.',
                ],
                'deliverables' => [
                    'id' => ['Konsep & naskah', 'Produksi panggung', 'Talent & hiburan', 'Perizinan', 'Manajemen acara', 'Laporan pasca-acara'],
                    'en' => ['Concept & script', 'Stage production', 'Talent & entertainment', 'Permits', 'Event management', 'Post-event report'],
                ],
                'accent' => 'papaya',
                'shape' => 'diamond',
                'project' => 'peluncuran-nusantara',
            ],
            [
                'slug' => 'brand-activation',
                'title' => ['id' => 'Brand Activation', 'en' => 'Brand Activation'],
                'tagline' => ['id' => 'Merek yang bisa disentuh.', 'en' => 'A brand people can touch.'],
                'description' => [
                    'id' => 'Pengalaman merek di ruang publik, ritel, dan komunitas yang mengubah orang lewat dari sekadar melihat.',
                    'en' => 'Brand experiences in public spaces, retail, and communities that turn people from spectators into participants.',
                ],
                'deliverables' => [
                    'id' => ['Ide & mekanik', 'Desain booth', 'Produksi', 'Crew lapangan', 'Sampling', 'Pengukuran'],
                    'en' => ['Idea & mechanic', 'Booth design', 'Production', 'Field crew', 'Sampling', 'Measurement'],
                ],
                'accent' => 'citron',
                'shape' => 'star',
                'project' => 'activation-rasa-lokal',
            ],
            [
                'slug' => 'mice',
                'title' => ['id' => 'MICE & Conference', 'en' => 'MICE & Conference'],
                'tagline' => ['id' => 'Konten yang rapi, pengalaman yang hidup.', 'en' => 'Clean content, a living experience.'],
                'description' => [
                    'id' => 'Konferensi, seminar, incentive trip, dan pertemuan korporat yang harus berjalan presisi tanpa terasa kaku.',
                    'en' => 'Conferences, seminars, incentive trips, and corporate meetings that run precisely without feeling stiff.',
                ],
                'deliverables' => [
                    'id' => ['Program & rundown', 'Produksi & AV', 'Registrasi', 'Akomodasi', 'Transportasi', 'Dokumentasi'],
                    'en' => ['Program & rundown', 'Production & AV', 'Registration', 'Accommodation', 'Transport', 'Documentation'],
                ],
                'accent' => 'lavender',
                'shape' => 'hook',
                'project' => 'mice-bali',
            ],
            [
                'slug' => 'internal-gathering',
                'title' => ['id' => 'Internal & Gathering', 'en' => 'Internal & Gathering'],
                'tagline' => ['id' => 'Tim yang pulang dengan cerita.', 'en' => 'A team that goes home with a story.'],
                'description' => [
                    'id' => 'Kickoff, gathering, employee experience, dan perayaan internal yang membuat orang merasa bagian dari sesuatu.',
                    'en' => 'Kickoffs, gatherings, employee experiences, and internal celebrations that make people feel part of something.',
                ],
                'deliverables' => [
                    'id' => ['Konsep & tema', 'Venue & logistik', 'Aktivitas tim', 'Produksi', 'Konsumsi', 'Dokumentasi'],
                    'en' => ['Concept & theme', 'Venue & logistics', 'Team activities', 'Production', 'Catering', 'Documentation'],
                ],
                'accent' => 'green',
                'shape' => 'lattice',
                'project' => 'gathering-samudra',
            ],
            [
                'slug' => 'exhibition-roadshow',
                'title' => ['id' => 'Exhibition & Roadshow', 'en' => 'Exhibition & Roadshow'],
                'tagline' => ['id' => 'Satu standar, banyak kota.', 'en' => 'One standard, many cities.'],
                'description' => [
                    'id' => 'Booth pameran dan roadshow multi-kota yang menjaga konsistensi merek di setiap lokasi.',
                    'en' => 'Exhibition booths and multi-city roadshows that keep the brand consistent in every location.',
                ],
                'deliverables' => [
                    'id' => ['Desain booth', 'Produksi modular', 'Logistik antar-kota', 'Instalasi', 'Crew lokal', 'Laporan'],
                    'en' => ['Booth design', 'Modular production', 'Inter-city logistics', 'Installation', 'Local crew', 'Reporting'],
                ],
                'accent' => 'papaya',
                'shape' => 'diamond',
                'project' => 'roadshow-energi-baru',
            ],
            [
                'slug' => 'destination-event',
                'title' => ['id' => 'Destination Event', 'en' => 'Destination Event'],
                'tagline' => ['id' => 'Acara di destinasi.', 'en' => 'Destination events.'],
                'description' => [
                    'id' => 'Gathering, incentive, dan peluncuran di Lombok, Mandalika, dan Indonesia Timur.',
                    'en' => 'Gatherings, incentives, and launches in Lombok, Mandalika, and Eastern Indonesia.',
                ],
                'deliverables' => [
                    'id' => ['Riset venue', 'Perizinan lokal', 'Transportasi', 'Akomodasi', 'Produksi di lokasi', 'Rencana cuaca'],
                    'en' => ['Venue research', 'Local permits', 'Transport', 'Accommodation', 'On-site production', 'Weather plan'],
                ],
                'accent' => 'citron',
                'shape' => 'lattice',
                'project' => 'gathering-samudra',
            ],
        ];
    }

    public static function serviceBySlug(string $slug): ?array
    {
        foreach (self::services() as $service) {
            if ($service['slug'] === $slug) {
                return $service;
            }
        }

        return null;
    }

    public static function categories(): array
    {
        return Albums::categories();
    }

    public static function albums(): array
    {
        return Albums::all();
    }

    public static function album(string $slug): ?array
    {
        return Albums::find($slug);
    }

    public static function gallery(): array
    {
        return Albums::gallery();
    }

    public static function clients(): array
    {
        return [
            ['sector' => 'FMCG'],
            ['sector' => 'Telco'],
            ['sector' => 'Banking'],
            ['sector' => 'Automotive'],
            ['sector' => 'Technology'],
            ['sector' => 'Retail'],
        ];
    }

    public static function testimonials(): array
    {
        return [
            [
                'name' => 'R.P.',
                'quote' => [
                    'id' => 'Tim ini membuat ide yang rumit terasa sederhana di hari-H. Tidak ada satu pun momen yang kami biarkan tanpa alasan.',
                    'en' => 'This team made a complex idea feel simple on the day. Not a single moment was left without a reason.',
                ],
                'role' => ['id' => 'Marketing Director, FMCG', 'en' => 'Marketing Director, FMCG'],
                'city' => ['id' => 'Jakarta', 'en' => 'Jakarta'],
            ],
            [
                'name' => 'A.H.',
                'quote' => [
                    'id' => 'Mereka menguasai lapangan. Tidak ada drama, semua terukur, dan kru lokalnya bekerja seperti tim internal kami sendiri.',
                    'en' => 'They own the ground. No drama, everything measured, and the local crew worked like our own internal team.',
                ],
                'role' => ['id' => 'Head of People, Technology', 'en' => 'Head of People, Technology'],
                'city' => ['id' => 'Lombok', 'en' => 'Lombok'],
            ],
            [
                'name' => 'B.M.',
                'quote' => [
                    'id' => 'Standar produksinya terasa seperti agensi Jakarta, tapi pemahaman lokasinya jauh lebih dalam.',
                    'en' => 'The production standard feels like a Jakarta agency, but the understanding of the location is far deeper.',
                ],
                'role' => ['id' => 'Brand Manager, Retail', 'en' => 'Brand Manager, Retail'],
                'city' => ['id' => 'Surabaya', 'en' => 'Surabaya'],
            ],
        ];
    }

    public static function faqs(): array
    {
        return [
            [
                'q' => ['id' => 'Kota mana saja yang bisa dikerjakan?', 'en' => 'Which cities do you cover?'],
                'a' => [
                    'id' => 'Jakarta, Surabaya, Makassar, Denpasar, dan Lombok. Berikutnya Balikpapan, Semarang, Medan, dan Yogyakarta.',
                    'en' => 'Jakarta, Surabaya, Makassar, Denpasar, and Lombok. Next are Balikpapan, Semarang, Medan, and Yogyakarta.',
                ],
            ],
            [
                'q' => ['id' => 'Berapa lama waktu persiapan?', 'en' => 'How much lead time do you need?'],
                'a' => [
                    'id' => 'Idealnya 4 sampai 8 minggu. Untuk acara besar, 3 bulan lebih aman.',
                    'en' => 'Ideally four to eight weeks. For a large event, three months is safer.',
                ],
            ],
            [
                'q' => ['id' => 'Apakah bisa bantu venue dan izin?', 'en' => 'Can you help with venues and permits?'],
                'a' => [
                    'id' => 'Ya. Kami bantu cari venue, urus izin, dan koordinasi dengan pengelola gedung.',
                    'en' => 'Yes. We help find the venue, handle permits, and coordinate with the building manager.',
                ],
            ],
            [
                'q' => ['id' => 'Apakah produksi dan kru termasuk?', 'en' => 'Are production and crew included?'],
                'a' => [
                    'id' => 'Ya. Satu tim menangani konsep, produksi, kru, dan laporan.',
                    'en' => 'Yes. One team handles concept, production, crew, and reporting.',
                ],
            ],
            [
                'q' => ['id' => 'Bagaimana budget ditentukan?', 'en' => 'How is the budget set?'],
                'a' => [
                    'id' => 'Kami tidak memakai paket harga tetap. Estimasi disusun dari skala acara, kota, produksi, dan kebutuhan teknis. Kirim perkiraan budget Anda, kami akan bilang kalau realistis atau perlu disesuaikan.',
                    'en' => 'We do not use fixed packages. The estimate comes from the event scale, city, production, and technical needs. Send your budget range and we will tell you if it is realistic or needs adjusting.',
                ],
            ],
            [
                'q' => ['id' => 'Bagaimana termin pembayaran?', 'en' => 'How do payment terms work?'],
                'a' => [
                    'id' => 'Termin disesuaikan dengan skala acara dan disepakati di kontrak.',
                    'en' => 'Terms depend on the event scale and are agreed in the contract.',
                ],
            ],
            [
                'q' => ['id' => 'Apakah ada laporan setelah acara?', 'en' => 'Do you provide a post-event report?'],
                'a' => [
                    'id' => 'Ada. Isinya jumlah kehadiran, dokumentasi, dan catatan evaluasi.',
                    'en' => 'Yes. It covers attendance, documentation, and evaluation notes.',
                ],
            ],
        ];
    }

    public static function cities(): array
    {
        return [
            ['code' => 'CGK', 'name' => 'Jakarta', 'tz' => 'Asia/Jakarta', 'zone' => 'WIB', 'status' => 'done'],
            ['code' => 'SUB', 'name' => 'Surabaya', 'tz' => 'Asia/Jakarta', 'zone' => 'WIB', 'status' => 'done'],
            ['code' => 'UPG', 'name' => 'Makassar', 'tz' => 'Asia/Makassar', 'zone' => 'WITA', 'status' => 'done'],
            ['code' => 'DPS', 'name' => 'Denpasar', 'tz' => 'Asia/Makassar', 'zone' => 'WITA', 'status' => 'done'],
            ['code' => 'LOP', 'name' => 'Lombok', 'tz' => 'Asia/Makassar', 'zone' => 'WITA', 'status' => 'done'],
            ['code' => 'BPN', 'name' => 'Balikpapan', 'tz' => 'Asia/Makassar', 'zone' => 'WITA', 'status' => 'next'],
            ['code' => 'SRG', 'name' => 'Semarang', 'tz' => 'Asia/Jakarta', 'zone' => 'WIB', 'status' => 'next'],
            ['code' => 'KNO', 'name' => 'Medan', 'tz' => 'Asia/Jakarta', 'zone' => 'WIB', 'status' => 'next'],
            ['code' => 'JOG', 'name' => 'Yogyakarta', 'tz' => 'Asia/Jakarta', 'zone' => 'WIB', 'status' => 'next'],
        ];
    }

    public static function activeCities(): array
    {
        return array_values(array_filter(
            self::cities(),
            fn (array $city): bool => $city['status'] === 'done'
        ));
    }

    public static function contact(): array
    {
        return [
            'email' => 'hello@motif27.id',
            'phone_display' => '+62 896-6613-7788',
            'phone_href' => '+6289666137788',
            'whatsapp' => 'https://wa.me/6289666137788',
            'address' => [
                'id' => 'Jl. Meninting Raya BTN No. 50, Kekalik Jaya, Mataram, Nusa Tenggara Barat',
                'en' => 'Jl. Meninting Raya BTN No. 50, Kekalik Jaya, Mataram, West Nusa Tenggara',
            ],
            'hours' => [
                'id' => 'Senin–Sabtu, 09.00–17.00 WITA',
                'en' => 'Monday–Saturday, 09.00–17.00 WITA',
            ],
        ];
    }
}
