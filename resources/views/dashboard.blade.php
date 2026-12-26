<x-layout :title="'Dashboard '.ucfirst(auth()->user()->role)">
    <div @class(['mb-6 grid gap-4 sm:grid-cols-2', 'xl:grid-cols-4' => auth()->user()->role === 'admin', 'lg:grid-cols-3' => auth()->user()->role !== 'admin'])>
        @foreach($cards as $card)
            <a href="{{ route($card['route']) }}" class="panel flex items-center justify-between gap-4 p-6 transition hover:border-indigo-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                <div><p class="text-sm text-slate-500">{{ $card['label'] }}</p><p class="mt-3 text-3xl font-bold text-slate-900">{{ number_format($card['value'], 0, ',', '.') }}</p></div>
                <span class="step-icon"><x-menu-icon :name="$card['icon']" /></span>
            </a>
        @endforeach
    </div>

    <section class="panel">
        @if(auth()->user()->role === 'admin')
            <div class="panel-heading justify-between"><h2 class="font-semibold">Stok Habis</h2><a href="{{ route('obat.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Lihat Obat →</a></div>
            <div class="overflow-x-auto"><table class="w-full text-left text-sm">
                <thead><tr><th class="table-head">Obat</th><th class="table-head">Kemasan</th><th class="table-head text-right">Aksi</th></tr></thead>
                <tbody>@forelse($items as $obat)
                    <tr><td class="table-cell font-semibold">{{ $obat->nama_obat }}</td><td class="table-cell text-slate-500">{{ $obat->kemasan ?: '—' }}</td><td class="table-cell text-right"><a href="{{ route('obat.stock.index', $obat) }}" class="btn-secondary">Kelola Stok</a></td></tr>
                @empty<tr><td colspan="3" class="p-10 text-center text-slate-400">Tidak ada obat yang habis.</td></tr>@endforelse</tbody>
            </table></div>
        @elseif(auth()->user()->role === 'dokter')
            <div class="panel-heading justify-between"><h2 class="font-semibold">Menunggu Pemeriksaan</h2><a href="{{ route('periksa-pasien.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Lihat Semua →</a></div>
            <div class="overflow-x-auto"><table class="w-full text-left text-sm">
                <thead><tr><th class="table-head">Antrean</th><th class="table-head">Pasien</th><th class="table-head">Jadwal</th><th class="table-head text-right">Aksi</th></tr></thead>
                <tbody>@forelse($items as $registration)
                    <tr><td class="table-cell"><span class="queue-number">{{ str_pad($registration->no_antrian, 2, '0', STR_PAD_LEFT) }}</span></td><td class="table-cell font-semibold">{{ $registration->pasien->nama }}</td><td class="table-cell whitespace-nowrap text-slate-500">{{ $registration->jadwalPeriksa->hari }}, {{ substr($registration->jadwalPeriksa->jam_mulai, 0, 5) }}</td><td class="table-cell text-right"><a href="{{ route('periksa-pasien.create', $registration->id) }}" class="btn-secondary">Periksa</a></td></tr>
                @empty<tr><td colspan="4" class="p-10 text-center text-slate-400">Tidak ada pasien menunggu.</td></tr>@endforelse</tbody>
            </table></div>
        @else
            <div class="panel-heading flex-wrap justify-between"><h2 class="font-semibold">Pendaftaran Terakhir</h2><a href="{{ route('pasien.daftar') }}" class="btn-primary">Daftar Periksa</a></div>
            <div class="overflow-x-auto"><table class="w-full text-left text-sm">
                <thead><tr><th class="table-head">Antrean</th><th class="table-head">Poli / Dokter</th><th class="table-head">Jadwal</th><th class="table-head">Status</th><th class="table-head text-right">Aksi</th></tr></thead>
                <tbody>@forelse($items as $registration)
                    <tr><td class="table-cell"><span class="queue-number">{{ str_pad($registration->no_antrian, 2, '0', STR_PAD_LEFT) }}</span></td><td class="table-cell"><p class="font-semibold">{{ $registration->jadwalPeriksa->dokter->poli?->nama_poli ?: '—' }}</p><p class="mt-1 text-xs text-slate-500">{{ $registration->jadwalPeriksa->dokter->nama }}</p></td><td class="table-cell whitespace-nowrap text-slate-500">@if($registration->tanggal_periksa)<p class="mb-1 text-sm font-medium text-slate-700">{{ $registration->tanggal_periksa->locale('id')->translatedFormat('d M Y') }}</p>@endif{{ $registration->jadwalPeriksa->hari }}, {{ substr($registration->jadwalPeriksa->jam_mulai, 0, 5) }}</td><td class="table-cell"><span class="{{ $registration->periksas->isEmpty() ? 'badge-waiting' : 'badge-success' }}">{{ $registration->periksas->isEmpty() ? 'Menunggu' : 'Selesai' }}</span></td><td class="table-cell text-right">@if($registration->periksas->isNotEmpty())<a href="{{ route('pasien.riwayat-poli.show', $registration->id) }}" class="btn-secondary">Detail →</a>@else<span class="text-slate-300">—</span>@endif</td></tr>
                @empty<tr><td colspan="5" class="p-10 text-center text-slate-400">Belum ada pendaftaran.</td></tr>@endforelse</tbody>
            </table></div>
        @endif
    </section>
</x-layout>
