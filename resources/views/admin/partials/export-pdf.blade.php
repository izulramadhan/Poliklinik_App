<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $report->title }} — Poliklinik</title>
    <style>
        @page { margin: 32px 30px 44px; }
        body { font-family: DejaVu Sans, sans-serif; color: #334155; font-size: 9px; }
        .brand { color: #4338ca; font-size: 11px; font-weight: bold; letter-spacing: 2px; }
        h1 { color: #0f172a; font-size: 23px; margin: 10px 0 6px; }
        .meta { color: #64748b; font-size: 9px; margin-bottom: 22px; }
        table { border-collapse: collapse; width: 100%; table-layout: fixed; }
        thead { display: table-header-group; }
        th { background: #4338ca; color: white; text-align: left; padding: 10px 8px; font-size: 8px; }
        td { padding: 9px 8px; border-bottom: 1px solid #e2e8f0; vertical-align: top; overflow-wrap: break-word; }
        tr:nth-child(even) td { background: #f8fafc; }
        .id { width: 28px; }
        .number { text-align: right; }
        .empty { text-align: center; padding: 30px; color: #64748b; }
        footer { position: fixed; bottom: -26px; left: 0; right: 0; padding-top: 8px; border-top: 1px solid #e2e8f0; font-size: 8px; color: #94a3b8; }
        .page { float: right; }
        .page:after { content: counter(page); }
    </style>
</head>
<body>
    <div class="brand">POLIKLINIK</div>
    <h1>{{ $report->title }}</h1>
    <p class="meta">Diekspor pada {{ $exportedAt->locale('id')->translatedFormat('d F Y, H:i') }} · Total {{ count($report->rows) }} data</p>
    <table>
        <thead><tr>@foreach($report->headings as $heading)<th @class(['id' => $loop->first, 'number' => $heading === 'Harga (Rp)'])>{{ $heading }}</th>@endforeach</tr></thead>
        <tbody>
            @forelse($report->rows as $row)
                <tr>@foreach($row as $index => $value)<td @class(['number' => $report->headings[$index] === 'Harga (Rp)'])>{{ $report->headings[$index] === 'Harga (Rp)' ? number_format($value, 0, ',', '.') : ($value === null || $value === '' ? '—' : $value) }}</td>@endforeach</tr>
            @empty
                <tr><td colspan="{{ count($report->headings) }}" class="empty">Belum ada data untuk diekspor.</td></tr>
            @endforelse
        </tbody>
    </table>
    <footer>Poliklinik · {{ $report->title }}<span class="page">Halaman </span></footer>
</body>
</html>
