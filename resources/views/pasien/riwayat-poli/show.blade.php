<x-layout title="Detail Pendaftaran Poli">
    <a href="{{ route('pasien.riwayat-poli.index') }}" class="mb-5 inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-indigo-700">← Riwayat Pendaftaran Poli</a>
    <section class="mb-6 flex flex-wrap items-center justify-between gap-5 rounded-2xl bg-linear-to-br from-indigo-700 to-indigo-900 p-6 text-white sm:p-8">
        <div class="flex items-center gap-4"><span class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-white/10 ring-1 ring-white/20"><x-menu-icon name="clinic" /></span><div><p class="text-xs text-indigo-200">Pendaftaran #{{ $pendaftaran->id }}</p><h2 class="mt-1 text-xl font-bold sm:text-2xl">{{ $pendaftaran->jadwalPeriksa->dokter->poli?->nama_poli ?: 'Poli' }}</h2><p class="mt-2 text-sm text-indigo-100">{{ $pendaftaran->jadwalPeriksa->dokter->nama }}</p></div></div>
        <span class="inline-flex items-center gap-2 rounded-full bg-emerald-400/15 px-4 py-2 text-xs font-semibold text-emerald-100 ring-1 ring-emerald-300/25"><span class="size-1.5 rounded-full bg-emerald-300" aria-hidden="true"></span>Sudah diperiksa</span>
    </section>
    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_300px]">
        <div class="flex min-w-0 flex-col gap-6">
            <section class="panel">
                <div class="panel-heading"><span class="step-icon"><x-menu-icon name="examination" /></span><h2 class="font-semibold">Hasil Pemeriksaan</h2></div>
                <div class="space-y-6 p-6">
                    <div class="grid gap-5 border-b border-slate-100 pb-6 sm:grid-cols-2">
                        <div><p class="field-label">Tanggal kunjungan</p><p class="text-sm font-medium text-slate-700">{{ $pendaftaran->tanggal_periksa?->locale('id')->translatedFormat('d F Y') ?: '—' }}</p><p class="mt-1 text-xs text-slate-400">{{ $pendaftaran->jadwalPeriksa->hari }}, {{ substr($pendaftaran->jadwalPeriksa->jam_mulai, 0, 5) }}–{{ substr($pendaftaran->jadwalPeriksa->jam_selesai, 0, 5) }}</p></div>
                        <div><p class="field-label">Diperiksa pada</p><p class="text-sm font-medium text-slate-700">{{ $periksa->tgl_periksa->locale('id')->translatedFormat('d F Y') }}</p><p class="mt-1 text-xs text-slate-400">{{ $periksa->tgl_periksa->format('H:i') }}</p></div>
                    </div>
                    <div><h3 class="field-label">Keluhan</h3><p class="text-sm leading-7 whitespace-pre-wrap text-slate-600">{{ $pendaftaran->keluhan }}</p></div>
                    <div><h3 class="field-label">Catatan dokter</h3><p class="rounded-xl bg-slate-50 p-4 text-sm leading-7 whitespace-pre-wrap text-slate-600">{{ $periksa->catatan ?: '—' }}</p></div>
                </div>
            </section>
            <section class="panel overflow-hidden">
                <div class="panel-heading"><span class="step-icon"><x-menu-icon name="medicine" /></span><h2 class="font-semibold">Obat yang Diberikan</h2></div>
                <div class="overflow-x-auto"><table class="w-full text-left text-sm">
                    <thead><tr><th class="table-head">Obat</th><th class="table-head">Kemasan</th><th class="table-head text-right">Jumlah</th></tr></thead>
                    <tbody>@forelse($periksa->detailPeriksas as $detail)
                        <tr><td class="table-cell font-semibold">{{ $detail->obat->nama_obat }}</td><td class="table-cell text-slate-500">{{ $detail->obat->kemasan ?: '—' }}</td><td class="table-cell text-right font-semibold text-indigo-700">{{ $detail->jumlah }} unit</td></tr>
                    @empty<tr><td colspan="3" class="p-8 text-center text-slate-400">Tidak ada obat.</td></tr>@endforelse</tbody>
                </table></div>
            </section>
        </div>
        <aside class="panel overflow-hidden">
            <div class="panel-heading"><h2 class="font-semibold">Ringkasan</h2></div>
            <div class="p-6">
                <div class="mb-6 rounded-xl bg-indigo-50 px-5 py-6 text-center"><p class="text-xs font-medium text-indigo-500">Nomor Antrean</p><p class="mt-2 text-4xl font-bold tracking-tight text-indigo-800">{{ str_pad($pendaftaran->no_antrian, 2, '0', STR_PAD_LEFT) }}</p></div>
                <dl class="space-y-5 text-sm"><div><dt class="field-label">Pasien</dt><dd class="font-semibold text-slate-700">{{ auth()->user()->nama }}</dd></div><div><dt class="field-label">Nomor rekam medis</dt><dd class="text-slate-600">{{ auth()->user()->no_rm ?: '—' }}</dd></div><div class="border-t border-slate-100 pt-5"><dt class="text-xs text-slate-500">Total Biaya</dt><dd class="mt-2 text-2xl font-bold text-indigo-700">Rp {{ number_format($periksa->biaya_periksa, 0, ',', '.') }}</dd></div></dl>
            </div>
        </aside>
    </div>
</x-layout>
