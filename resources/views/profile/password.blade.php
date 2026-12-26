<x-layout title="Ganti Password" subtitle="Perbarui password untuk menjaga keamanan akun Anda.">
    <x-account-layout :user="$user">
        <section class="panel">
            <div class="panel-heading"><span class="step-icon"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6l8-3Z"/><path d="m8 12 3 3 5-5"/></svg></span><div><h2 class="text-base font-bold text-slate-900">Keamanan Akun</h2><p class="mt-1 text-xs text-slate-500">Gunakan password yang kuat dan hanya Anda yang tahu.</p></div></div>
            <form method="POST" action="{{ route('profile.password.update') }}" class="space-y-5 p-5 sm:p-6">
                @csrf
                @method('PUT')
                @foreach(['current_password' => ['Password saat ini', 'current-password', 'Masukkan password saat ini'], 'password' => ['Password baru', 'new-password', 'Buat password baru'], 'password_confirmation' => ['Konfirmasi password baru', 'new-password', 'Ulangi password baru']] as $name => [$label, $autocomplete, $placeholder])
                    <div>
                        <label for="{{ $name }}" class="field-label">{{ $label }} <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <input id="{{ $name }}" name="{{ $name }}" type="password" class="field pr-24" autocomplete="{{ $autocomplete }}" placeholder="{{ $placeholder }}" @if($name !== 'current_password') minlength="8" maxlength="72" @endif required aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}" aria-describedby="{{ $name }}-error{{ $name === 'password' ? ' password-help' : '' }}">
                            <button type="button" data-toggle-password="{{ $name }}" aria-controls="{{ $name }}" aria-pressed="false" aria-label="Tampilkan {{ mb_strtolower($label) }}" class="absolute inset-y-1 right-1 rounded-md px-3 text-xs font-semibold text-indigo-600 hover:bg-indigo-50 focus-visible:outline-2 focus-visible:outline-indigo-600">Lihat</button>
                        </div>
                        @error($name)<p id="{{ $name }}-error" class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                        @if($name === 'password')<p id="password-help" class="mt-2 text-xs text-slate-400">Gunakan 8–72 karakter dan berbeda dari password saat ini.</p>@endif
                    </div>
                @endforeach
                <div class="rounded-xl border border-indigo-100 bg-indigo-50/60 p-4"><p class="text-xs font-semibold text-indigo-800">Tips untuk password yang lebih aman</p><p class="mt-2 text-xs leading-6 text-indigo-600">Kombinasikan huruf besar, huruf kecil, angka, dan simbol. Hindari nama atau tanggal lahir, dan gunakan password yang berbeda untuk setiap akun.</p></div>
                <div class="flex justify-end border-t border-slate-100 pt-5"><button type="submit" class="btn-primary">Simpan Password Baru</button></div>
            </form>
        </section>
    </x-account-layout>
</x-layout>
