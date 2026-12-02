<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>WhatsApp Leads | Motif 27</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #0b0b0b; color: #f4efe7; font-family: Arial, sans-serif; font-size: 14px; }
        .wrap { max-width: 1400px; margin: 0 auto; padding: 32px 20px 64px; }
        h1 { margin: 0 0 8px; font-size: 28px; }
        .meta { color: #a9a49c; margin: 0 0 24px; }
        .cards { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 24px; }
        .card { border: 1px solid #333; padding: 12px 16px; min-width: 140px; }
        .card b { display: block; font-size: 24px; margin-top: 4px; }
        .card span { color: #a9a49c; font-size: 11px; text-transform: uppercase; letter-spacing: .06em; }
        form { margin-bottom: 16px; display: flex; gap: 8px; }
        input, button { background: #141414; color: #f4efe7; border: 1px solid #444; padding: 8px 10px; }
        button { cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #2a2a2a; vertical-align: top; }
        th { color: #a9a49c; font-size: 11px; text-transform: uppercase; letter-spacing: .06em; }
        td { font-size: 12px; }
        .muted { color: #8a857d; }
        .pager { display: flex; gap: 8px; align-items: center; margin-top: 20px; }
        .pager a, .pager span { border: 1px solid #444; padding: 6px 10px; color: #f4efe7; text-decoration: none; }
        .empty { padding: 24px 0; color: #a9a49c; }
        @media (max-width: 800px) {
            table, thead, tbody, tr, th, td { display: block; }
            thead { display: none; }
            tr { border-bottom: 1px solid #333; padding: 10px 0; }
            td { border: 0; padding: 4px 0; }
            td::before { content: attr(data-label); display: inline-block; width: 110px; color: #8a857d; }
        }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>WhatsApp Leads</h1>
        <p class="meta">Satu akun admin. Data klik tombol WhatsApp.</p>

        <div class="cards">
            <div class="card"><span>Total</span><b>{{ $total }}</b></div>
            <div class="card"><span>Hari ini</span><b>{{ $today }}</b></div>
            <div class="card"><span>Halaman ini</span><b>{{ $leads->count() }}</b></div>
        </div>

        <form method="GET" action="{{ route('leads.index') }}">
            <input type="text" name="source" value="{{ $source }}" placeholder="Filter source, mis. hero">
            <button type="submit">Filter</button>
            @if ($source)
                <a href="{{ route('leads.index') }}" class="pager" style="border:0;">Reset</a>
            @endif
        </form>

        @if ($leads->isEmpty())
            <p class="empty">Belum ada klik WhatsApp.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Source</th>
                        <th>Halaman</th>
                        <th>Bahasa</th>
                        <th>Referrer</th>
                        <th>UTM</th>
                        <th>IP hash</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($leads as $lead)
                        <tr>
                            <td data-label="Waktu">{{ $lead->created_at->format('d M Y H:i') }}</td>
                            <td data-label="Source">{{ $lead->source ?? '-' }}</td>
                            <td data-label="Halaman">{{ $lead->page ?? '-' }}</td>
                            <td data-label="Bahasa">{{ strtoupper($lead->locale) }}</td>
                            <td data-label="Referrer" class="muted">{{ $lead->referrer ? \Illuminate\Support\Str::limit($lead->referrer, 70) : '-' }}</td>
                            <td data-label="UTM" class="muted">
                                {{ collect([$lead->utm_source, $lead->utm_medium, $lead->utm_campaign])->filter()->implode(' / ') ?: '-' }}
                            </td>
                            <td data-label="IP hash" class="muted">{{ $lead->ip_hash ? substr($lead->ip_hash, 0, 12).'...' : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="pager">
                @if ($leads->previousPageUrl())
                    <a href="{{ $leads->previousPageUrl() }}">Sebelumnya</a>
                @endif
                <span>Halaman {{ $leads->currentPage() }} dari {{ $leads->lastPage() }}</span>
                @if ($leads->nextPageUrl())
                    <a href="{{ $leads->nextPageUrl() }}">Berikutnya</a>
                @endif
            </div>
        @endif
    </div>
</body>
</html>
