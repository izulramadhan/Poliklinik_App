<x-layout title="Riwayat Pendaftaran Poli">
    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        <div class="panel flex items-center justify-between gap-4 p-5"><div><p class="text-xs font-medium text-slate-500">Total Pendaftaran</p><p class="mt-2 text-3xl font-bold text-slate-900">{{ $total }}</p></div><span class="step-icon"><x-menu-icon name="registration" /></span></div>
        <div class="panel flex items-center justify-between gap-4 p-5"><div><p class="text-xs font-medium text-slate-500">Menunggu</p><p class="mt-2 text-3xl font-bold text-amber-600">{{ $waiting }}</p></div><span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600"><x-menu-icon name="schedule" /></span></div>
        <div class="panel flex items-center justify-between gap-4 p-5"><div><p class="text-xs font-medium text-slate-500">Sudah Diperiksa</p><p class="mt-2 text-3xl font-bold text-emerald-600">{{ $completed }}</p></div><span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><x-menu-icon name="examination" /></span></div>
    </div>
    <section class="panel overflow-hidden">
        <div class="panel-heading flex-wrap justify-between gap-4">
            <div class="flex items-center gap-3"><span class="step-icon"><x-menu-icon name="history" /></span><h2 class="font-semibold text-slate-900">Semua Pendaftaran</h2></div>
            <a href="{{ route('pasien.daftar') }}" class="btn-primary"><x-menu-icon name="registration" /> Daftar Periksa</a>
        </div>
        <div class="overflow-x-auto"><table class="w-full text-left text-sm">
            <thead><tr><th class="table-head">Poli</th><th class="table-head">Dokter</th><th class="table-head">Tanggal Jadwal</th><th class="table-head">No. Antrean</th><th class="table-head">Status</th><th class="table-head text-right">Aksi</th></tr></thead>
            <tbody>
                @forelse($pendaftarans as $pendaftaran)
                    <tr class="transition hover:bg-slate-50/70">
                        <td class="table-cell"><p class="font-semibold text-slate-900">{{ $pendaftaran->jadwalPeriksa->dokter->poli?->nama_poli ?: '—' }}</p><p class="mt-1 text-xs text-slate-400">#{{ $pendaftaran->id }}</p></td>
                        <td class="table-cell text-slate-600">{{ $pendaftaran->jadwalPeriksa->dokter->nama }}</td>
                        <td class="table-cell whitespace-nowrap"><p class="font-medium text-slate-700">{{ $pendaftaran->tanggal_periksa?->locale('id')->translatedFormat('d M Y') ?: '—' }}</p><p class="mt-1 text-xs text-slate-400">{{ $pendaftaran->jadwalPeriksa->hari }}, {{ substr($pendaftaran->jadwalPeriksa->jam_mulai, 0, 5) }}–{{ substr($pendaftaran->jadwalPeriksa->jam_selesai, 0, 5) }}</p></td>
                        <td class="table-cell"><span class="queue-number">{{ str_pad($pendaftaran->no_antrian, 2, '0', STR_PAD_LEFT) }}</span></td>
                        <td class="table-cell"><span class="{{ $pendaftaran->periksas_exists ? 'badge-success' : 'badge-waiting' }}"><span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>{{ $pendaftaran->periksas_exists ? 'Sudah diperiksa' : 'Menunggu' }}</span></td>
                        <td class="table-cell text-right">@if($pendaftaran->periksas_exists)<a href="{{ route('pasien.riwayat-poli.show', $pendaftaran->id) }}" class="btn-secondary border-indigo-200 text-indigo-700" aria-label="Detail pendaftaran #{{ $pendaftaran->id }}">Detail <span aria-hidden="true">→</span></a>@else<span class="text-slate-300">—</span>@endif</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-14 text-center"><span class="mx-auto mb-4 flex size-14 items-center justify-center rounded-2xl bg-slate-50 text-slate-400"><x-menu-icon name="history" /></span><p class="text-sm font-medium text-slate-500">Belum ada pendaftaran.</p></td></tr>
                @endforelse
            </tbody>
        </table></div>
        @if($pendaftarans->hasPages())<div class="border-t border-slate-100 p-5">{{ $pendaftarans->links() }}</div>@endif
    </section>
</x-layout>
