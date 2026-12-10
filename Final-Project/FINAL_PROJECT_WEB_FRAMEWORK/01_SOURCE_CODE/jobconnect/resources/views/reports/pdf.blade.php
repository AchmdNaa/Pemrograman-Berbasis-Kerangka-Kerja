<!doctype html>
<html lang="id"><head><meta charset="utf-8">
<style>
    @page { margin: 1.4cm 1.4cm 1.6cm; }
    body { font-family: "DejaVu Sans", sans-serif; font-size: 9.5pt; color: #111827; }
    h1 { font-size: 16pt; margin: 0; color: #0f766e; }
    h2 { font-size: 11.5pt; margin: 16px 0 6px; color: #0f172a; border-bottom: 1.5px solid #0d9488; padding-bottom: 3px; }
    .meta { color: #475569; margin: 2px 0 10px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 0.6pt solid #cbd5e1; padding: 4px 6px; text-align: left; vertical-align: top; }
    th { background: #ccfbf1; font-weight: bold; }
    td.n, th.n { text-align: right; }
    .summary td { border: none; padding: 2px 16px 2px 0; }
    .summary .v { font-weight: bold; font-size: 12pt; color: #0f766e; }
    .footer { position: fixed; bottom: -1cm; left: 0; right: 0; font-size: 8pt; color: #94a3b8; text-align: right; }
</style></head>
<body>
<div class="footer">JobConnect · dicetak {{ now()->translatedFormat('d F Y H:i') }} WIB</div>
<h1>Laporan Rekrutmen JobConnect</h1>
<div class="meta">{{ $company ? $company->name . ' · ' : 'Seluruh platform · ' }}Periode {{ tgl($from, 'd F Y') }} – {{ tgl($to, 'd F Y') }}</div>
<table class="summary"><tr>@foreach ($summary as $k => $v)<td>{{ $k }}<br><span class="v">{{ $v }}</span></td>@endforeach</tr></table>

<h2>Lamaran per status</h2>
<table style="width: 50%"><thead><tr><th>Status</th><th class="n">Jumlah</th><th class="n">%</th></tr></thead>
<tbody>@foreach ($byStatus as $s)<tr><td>{{ $s['status'] }}</td><td class="n">{{ $s['jumlah'] }}</td><td class="n">{{ $s['persen'] }}</td></tr>@endforeach</tbody></table>

<h2>Pelamar per {{ strtolower($perLabel) }}</h2>
<table><thead><tr><th>{{ $perLabel }}</th><th class="n">Total</th><th class="n">Dikirim</th><th class="n">Diproses</th><th class="n">Wawancara</th><th class="n">Diterima</th><th class="n">Ditolak</th></tr></thead>
<tbody>@forelse ($perCompany as $r)<tr><td>{{ $r['nama'] }}</td><td class="n">{{ $r['total'] }}</td><td class="n">{{ $r['dikirim'] }}</td><td class="n">{{ $r['diproses'] }}</td><td class="n">{{ $r['wawancara'] }}</td><td class="n">{{ $r['diterima'] }}</td><td class="n">{{ $r['ditolak'] }}</td></tr>@empty<tr><td colspan="7">Tidak ada data.</td></tr>@endforelse</tbody></table>

<h2>Lowongan aktif ({{ count($activePostings) }})</h2>
<table><thead><tr><th>Lowongan</th>@unless ($company)<th>Perusahaan</th>@endunless<th>Kategori</th><th>Kota</th><th>Tipe</th><th>Posting</th><th>Batas</th><th class="n">Pelamar</th><th class="n">Diterima</th></tr></thead>
<tbody>@forelse ($activePostings as $p)<tr><td>{{ $p['judul'] }}</td>@unless ($company)<td>{{ $p['perusahaan'] }}</td>@endunless<td>{{ $p['kategori'] }}</td><td>{{ $p['kota'] }}</td><td>{{ $p['tipe'] }}</td><td>{{ $p['posting'] }}</td><td>{{ $p['batas'] }}</td><td class="n">{{ $p['pelamar'] }}</td><td class="n">{{ $p['diterima'] }}</td></tr>@empty<tr><td colspan="9">Tidak ada data.</td></tr>@endforelse</tbody></table>
</body></html>
