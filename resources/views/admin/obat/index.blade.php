<x-layout title="Daftar Obat">
    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        <div class="panel p-5"><p class="text-xs font-medium text-slate-500">Jenis obat</p><p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($obats->total(), 0, ',', '.') }}</p></div>
        <div class="panel border-indigo-100 bg-indigo-50/50 p-5"><p class="text-xs font-medium text-indigo-600">Total persediaan</p><p class="mt-2 text-2xl font-bold text-indigo-800">{{ number_format($totalStock, 0, ',', '.') }} <span class="text-xs font-medium">unit</span></p></div>
        <div class="panel p-5"><p class="text-xs font-medium text-slate-500">Stok habis</p><p class="mt-2 text-2xl font-bold text-rose-600">{{ $outOfStock }} <span class="text-xs font-medium">jenis obat</span></p></div>
    </div>
    <section class="panel">
        <div class="panel-heading flex-wrap justify-between">
            <div><h2 class="font-semibold">Manajemen Obat</h2></div>
            <div class="flex flex-wrap items-center gap-3">@include('admin.partials.export-buttons', ['resource' => 'obat'])<a href="{{ route('obat.create') }}" class="btn-primary">+ Tambah Obat</a></div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead><tr><th class="table-head">ID</th><th class="table-head">Nama obat</th><th class="table-head">Kemasan</th><th class="table-head">Harga</th><th class="table-head">Stok tersedia</th><th class="table-head text-right">Aksi</th></tr></thead>
                <tbody>
                    @forelse($obats as $obat)
                        <tr>
                            <td class="table-cell text-slate-400">#{{ $obat->id }}</td>
                            <td class="table-cell font-semibold">{{ $obat->nama_obat }}</td>
                            <td class="table-cell text-slate-500">{{ $obat->kemasan ?: '—' }}</td>
                            <td class="table-cell whitespace-nowrap font-semibold text-indigo-700">Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
                            <td class="table-cell"><span @class(['inline-flex items-center gap-2 whitespace-nowrap rounded-full px-3 py-1.5 text-xs font-semibold', 'bg-rose-50 text-rose-700' => $obat->stok === 0, 'bg-emerald-50 text-emerald-700' => $obat->stok > 0])><span class="size-1.5 rounded-full bg-current"></span>{{ $obat->stok === 0 ? 'Habis' : number_format($obat->stok, 0, ',', '.').' unit' }}</span></td>
                            <td class="table-cell"><div class="flex justify-end gap-2">
                                <a href="{{ route('obat.stock.index', $obat) }}" class="btn-secondary border-indigo-200 text-indigo-700">Kelola Stok</a>
                                <a href="{{ route('obat.edit', $obat) }}" class="btn-secondary">Edit</a>
                                <form method="POST" action="{{ route('obat.destroy', $obat) }}" data-confirm="Hapus obat ini dari katalog?">@csrf @method('DELETE')<button type="submit" @disabled($obat->detail_periksas_count > 0 || $obat->stok > 0 || $obat->has_stock_movements) title="{{ $obat->detail_periksas_count > 0 || $obat->stok > 0 || $obat->has_stock_movements ? 'Obat memiliki stok atau riwayat dan tidak dapat dihapus.' : 'Hapus obat' }}" class="btn-secondary border-red-100 text-red-600 disabled:cursor-not-allowed disabled:opacity-40">Hapus</button></form>
                            </div></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-12 text-center text-slate-400">Belum ada data obat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($obats->hasPages())<div class="border-t border-slate-100 p-5">{{ $obats->links() }}</div>@endif
    </section>
</x-layout>
