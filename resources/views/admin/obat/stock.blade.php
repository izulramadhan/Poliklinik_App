<x-layout title="Stok Obat">
    <a href="{{ route('obat.index') }}" class="mb-5 inline-block text-sm font-medium text-slate-500 hover:text-indigo-700">← Kembali ke manajemen obat</a>
    <section class="mb-6 flex flex-wrap items-center justify-between gap-5 rounded-2xl bg-linear-to-br from-indigo-700 to-violet-600 p-6 text-white sm:p-8">
        <div><p class="text-xs font-semibold uppercase tracking-widest text-indigo-200">Persediaan obat #{{ $obat->id }}</p><h2 class="mt-3 text-2xl font-bold">{{ $obat->nama_obat }}</h2><p class="mt-2 text-sm text-indigo-100">{{ $obat->kemasan ?: 'Kemasan belum diisi' }} · Rp {{ number_format($obat->harga, 0, ',', '.') }} / unit</p></div>
        <div class="rounded-xl border border-white/20 bg-white/10 px-7 py-4"><p class="text-xs text-indigo-100">Stok tersedia</p><p class="mt-2 text-4xl font-bold">{{ number_format($obat->stok, 0, ',', '.') }} <span class="text-sm font-medium text-indigo-200">unit</span></p></div>
    </section>
    <div class="grid items-start gap-6 xl:grid-cols-[340px_minmax(0,1fr)]">
        <section class="panel">
            <div class="panel-heading"><span class="step-icon">↕</span><div><h2 class="font-semibold">Mutasi Stok</h2></div></div>
            <form method="POST" action="{{ route('obat.stock.store', $obat) }}" class="space-y-5 p-6">
                @csrf
                <div><label for="jenis" class="field-label">Jenis transaksi</label><select id="jenis" name="jenis" class="field" required><option value="masuk" @selected(old('jenis', 'masuk') === 'masuk')>Obat masuk (+)</option><option value="keluar" @selected(old('jenis') === 'keluar')>Obat keluar (−)</option></select></div>
                <div><label for="jumlah" class="field-label">Jumlah unit</label><input id="jumlah" name="jumlah" type="number" min="1" max="2147483647" step="1" value="{{ old('jumlah') }}" class="field" placeholder="Jumlah" required></div>
                <div><label for="keterangan" class="field-label">Keterangan</label><textarea id="keterangan" name="keterangan" class="field" rows="3" maxlength="255" placeholder="Keterangan transaksi" required>{{ old('keterangan') }}</textarea></div>
                <button type="submit" class="btn-primary w-full">Simpan Mutasi Stok</button>
            </form>
        </section>
        <section class="panel min-w-0">
            <div class="panel-heading justify-between"><div><h2 class="font-semibold">Riwayat Stok</h2><p class="mt-1 text-xs text-slate-500">{{ $mutations->total() }} transaksi</p></div></div>
            <div class="overflow-x-auto"><table class="w-full text-left text-sm">
                <thead><tr><th class="table-head">Waktu / Petugas</th><th class="table-head">Transaksi</th><th class="table-head">Perubahan stok</th><th class="table-head">Keterangan</th></tr></thead>
                <tbody>@forelse($mutations as $mutation)
                    <tr><td class="table-cell"><p class="whitespace-nowrap text-xs text-slate-600">{{ \Illuminate\Support\Carbon::parse($mutation->created_at)->format('d/m/Y H:i') }}</p><p class="mt-1 text-xs text-slate-400">{{ $mutation->nama_petugas ?: 'Akun dihapus' }}</p></td>
                        <td class="table-cell"><span @class(['inline-flex whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold', 'bg-emerald-50 text-emerald-700' => $mutation->jenis === 'masuk', 'bg-rose-50 text-rose-700' => $mutation->jenis === 'keluar'])>{{ $mutation->jenis === 'masuk' ? '+' : '−' }}{{ number_format($mutation->jumlah, 0, ',', '.') }} unit</span></td>
                        <td class="table-cell whitespace-nowrap text-xs"><span class="text-slate-400">{{ number_format($mutation->stok_sebelum, 0, ',', '.') }}</span><span class="mx-2 text-slate-300">→</span><span class="font-semibold">{{ number_format($mutation->stok_sesudah, 0, ',', '.') }}</span></td>
                        <td class="table-cell min-w-40 text-xs leading-6 text-slate-500">{{ $mutation->keterangan }}</td>
                    </tr>
                @empty<tr><td colspan="4" class="p-10 text-center text-sm text-slate-400">Belum ada transaksi.</td></tr>@endforelse</tbody>
            </table></div>
            @if($mutations->hasPages())<div class="border-t border-slate-100 p-5">{{ $mutations->links() }}</div>@endif
        </section>
    </div>
</x-layout>
