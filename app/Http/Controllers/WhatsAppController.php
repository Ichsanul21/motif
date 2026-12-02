<?php

namespace App\Http\Controllers;

use App\Models\WhatsAppLead;
use App\Support\Content;
use Illuminate\Http\Request;

class WhatsAppController extends Controller
{
    public function __invoke(Request $request)
    {
        $locale = $request->query('locale') === 'en' ? 'en' : 'id';
        $source = mb_substr((string) $request->query('source', 'direct'), 0, 60);
        $page = mb_substr((string) $request->query('page', ''), 0, 255);
        $referrer = mb_substr((string) $request->headers->get('referer', ''), 0, 2000);
        $agent = mb_substr((string) $request->userAgent(), 0, 500);

        WhatsAppLead::create([
            'source' => $source,
            'page' => $page !== '' ? $page : null,
            'locale' => $locale,
            'referrer' => $referrer !== '' ? $referrer : null,
            'user_agent' => $agent !== '' ? $agent : null,
            'ip_hash' => hash('sha256', (string) $request->ip().config('app.key')),
            'utm_source' => mb_substr((string) $request->query('utm_source', ''), 0, 120) ?: null,
            'utm_medium' => mb_substr((string) $request->query('utm_medium', ''), 0, 120) ?: null,
            'utm_campaign' => mb_substr((string) $request->query('utm_campaign', ''), 0, 120) ?: null,
        ]);

        $phone = preg_replace('/\D+/', '', Content::contact()['phone_href']);
        $message = $locale === 'en'
            ? "Hello Motif 27, I would like to plan an event.\n\nEvent type:\nCity:\nHeadcount:\nEstimated date:\nEstimated budget:"
            : "Halo Motif 27, saya ingin merencanakan acara.\n\nJenis acara:\nKota:\nJumlah peserta:\nPerkiraan tanggal:\nPerkiraan budget:";

        return redirect()->away('https://wa.me/'.$phone.'?text='.rawurlencode($message));
    }
}
