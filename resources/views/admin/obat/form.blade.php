<div><label for="nama_obat" class="field-label">Nama obat <span class="text-red-500">*</span></label><input id="nama_obat" name="nama_obat" type="text" class="field" maxlength="255" value="{{ old('nama_obat', $obat->nama_obat) }}" placeholder="Nama obat" required autofocus></div>
<div><label for="kemasan" class="field-label">Kemasan</label><input id="kemasan" name="kemasan" type="text" class="field" maxlength="35" value="{{ old('kemasan', $obat->kemasan) }}" placeholder="Kemasan"></div>
<div><label for="harga" class="field-label">Harga (Rp) <span class="text-red-500">*</span></label><input id="harga" name="harga" type="number" min="0" max="2147483647" step="1" class="field" value="{{ old('harga', $obat->harga) }}" placeholder="Harga" required></div>
@if(! $obat->exists)
    <div><label for="stok_awal" class="field-label">Stok awal <span class="text-red-500">*</span></label><input id="stok_awal" name="stok_awal" type="number" min="0" max="2147483647" step="1" class="field" value="{{ old('stok_awal', 0) }}" required></div>
@else
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-indigo-50 p-4"><div><p class="text-xs text-indigo-600">Stok saat ini</p><p class="mt-1 text-xl font-bold text-indigo-800">{{ number_format($obat->stok, 0, ',', '.') }} <span class="text-xs font-medium">unit</span></p></div><a href="{{ route('obat.stock.index', $obat) }}" class="btn-secondary">Kelola Stok</a></div>
@endif
<div class="flex justify-end gap-3 border-t border-slate-100 pt-5"><a href="{{ route('obat.index') }}" class="btn-secondary">Batal</a><button type="submit" class="btn-primary">{{ $obat->exists ? 'Simpan Perubahan' : 'Simpan Obat' }}</button></div>
