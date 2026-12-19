<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 28px 30px 36px; }
        body { font-family: DejaVu Sans, sans-serif; color: #172033; font-size: 9px; }
        .topline { height: 5px; background: #16834b; margin: -28px -30px 22px; }
        .brand { color: #16834b; font-size: 10px; font-weight: bold; letter-spacing: 1.2px; text-transform: uppercase; }
        h1 { font-size: 21px; margin: 6px 0; }
        .meta { color: #64748b; font-size: 9px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        th { background: #0f2b20; color: #fff; font-size: 8px; text-align: left; padding: 9px 7px; }
        td { border-bottom: 1px solid #e2e8f0; padding: 8px 7px; vertical-align: top; }
        tbody tr:nth-child(even) { background: #f7faf8; }
        .empty { color: #64748b; text-align: center; padding: 25px; }
        .footer { color: #64748b; font-size: 8px; margin-top: 16px; border-top: 1px solid #e2e8f0; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="topline"></div>
    <div class="brand">{{ \App\Models\PlatformSetting::valueFor('platform_name', 'SunuPharma') }}</div>
    <h1>{{ $title }}</h1>
    <div class="meta">Document généré le {{ $generatedAt->format('d/m/Y à H:i') }} · {{ count($rows) }} ligne(s)</div>
    <table>
        <thead><tr>@foreach($headers as $header)<th>{{ $header }}</th>@endforeach</tr></thead>
        <tbody>
            @forelse($rows as $row)
                <tr>@foreach($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
            @empty
                <tr><td colspan="{{ count($headers) }}" class="empty">Aucune donnée à exporter.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="footer">SunuPharma · Document administratif généré automatiquement.</div>
</body>
</html>
