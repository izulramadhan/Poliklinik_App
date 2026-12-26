<x-layout title="Profil Saya" subtitle="Kelola informasi pribadi dan kontak Anda.">
    <x-account-layout :user="$user">
        <section class="panel">
            <div class="panel-heading"><span class="step-icon">01</span><div><h2 class="text-base font-bold text-slate-900">Informasi Pribadi</h2><p class="mt-1 text-xs text-slate-500">Pastikan data Anda selalu lengkap dan terbaru.</p></div></div>
            <form method="POST" action="{{ route('profile.update') }}" class="space-y-5 p-5 sm:p-6">
                @csrf
                @method('PATCH')
                <div><label for="nama" class="field-label">Nama lengkap <span class="text-red-500">*</span></label><input id="nama" name="nama" class="field" value="{{ old('nama', $user->nama) }}" autocomplete="name" maxlength="255" required aria-invalid="{{ $errors->has('nama') ? 'true' : 'false' }}" aria-describedby="nama-error">@error('nama')<p id="nama-error" class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror</div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div><label for="email" class="field-label">Alamat email <span class="text-red-500">*</span></label><input id="email" name="email" type="email" class="field" value="{{ old('email', $user->email) }}" autocomplete="email" maxlength="255" required aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" aria-describedby="email-error">@error('email')<p id="email-error" class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror</div>
                    <div><label for="no_hp" class="field-label">Nomor HP</label><input id="no_hp" name="no_hp" type="tel" class="field" value="{{ old('no_hp', $user->no_hp) }}" autocomplete="tel" pattern="[0-9]{10,15}" maxlength="15" placeholder="Contoh: 081234567890" aria-invalid="{{ $errors->has('no_hp') ? 'true' : 'false' }}" aria-describedby="no_hp-error">@error('no_hp')<p id="no_hp-error" class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror</div>
                </div>
                <div><label for="alamat" class="field-label">Alamat lengkap</label><textarea id="alamat" name="alamat" class="field" rows="3" autocomplete="street-address" maxlength="255" placeholder="Jalan, nomor rumah, dan kota tempat tinggal" aria-invalid="{{ $errors->has('alamat') ? 'true' : 'false' }}" aria-describedby="alamat-error">{{ old('alamat', $user->alamat) }}</textarea>@error('alamat')<p id="alamat-error" class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror</div>
                <div class="rounded-xl border border-slate-100 bg-slate-50 p-4">
                    <p class="mb-3 text-xs font-semibold text-slate-600">Identitas terdaftar</p>
                    <dl class="grid gap-4 text-sm sm:grid-cols-2"><div><dt class="text-xs text-slate-400">NIK</dt><dd class="mt-1 font-medium text-slate-700">{{ $user->no_ktp ?: 'Belum tersedia' }}</dd></div>@if($user->role === 'pasien')<div><dt class="text-xs text-slate-400">Nomor rekam medis</dt><dd class="mt-1 font-medium text-slate-700">{{ $user->no_rm ?: 'Belum tersedia' }}</dd></div>@elseif($user->role === 'dokter')<div><dt class="text-xs text-slate-400">Poli</dt><dd class="mt-1 font-medium text-slate-700">{{ $user->poli?->nama_poli ?: 'Belum ditentukan' }}</dd></div>@endif</dl>
                    <p class="mt-3 text-xs leading-5 text-slate-400">Hubungi admin jika ada perubahan pada identitas terdaftar.</p>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-4 border-t border-slate-100 pt-5"><p class="text-xs text-slate-400"><span class="text-red-500">*</span> Wajib diisi</p><button type="submit" class="btn-primary"><svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>Simpan Perubahan</button></div>
            </form>
        </section>
    </x-account-layout>
</x-layout>
