<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1e1b4b">
    <title>Daftar Pasien — Poliklinik</title>
    <link rel="icon" href="{{ asset('bengkel-koding.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-svh bg-[#f3f5f9] font-sans text-slate-900 antialiased" style="background-image: url('{{ asset('batik-kawung.svg') }}');">
    <main class="mx-auto flex min-h-svh max-w-6xl flex-col justify-center gap-6 px-5 py-8 sm:px-8 lg:py-12">
        <a href="{{ route('home') }}" class="inline-flex w-fit items-center gap-2 rounded text-xs font-medium text-slate-500 transition hover:text-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-indigo-600">
            <span aria-hidden="true">←</span> Halaman awal
        </a>

        <div class="grid overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-[0_24px_80px_-32px_rgba(15,23,42,0.25)] lg:min-h-[640px] lg:grid-cols-[0.75fr_1.25fr]">
            <section class="relative hidden overflow-hidden bg-indigo-950 p-10 text-white lg:flex lg:flex-col lg:justify-between xl:p-12" aria-label="Poliklinik Bengkel Koding">
                <div class="pointer-events-none absolute -right-32 top-24 size-96 rounded-full border border-white/5" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -right-16 top-40 size-64 rounded-full border border-white/5" aria-hidden="true"></div>
                <div class="relative flex items-center gap-3">
                    <span class="flex size-11 items-center justify-center rounded-xl bg-white p-1.5">
                        <img src="{{ asset('bengkel-koding.png') }}" alt="" width="32" height="32" class="size-8 object-contain">
                    </span>
                    <div>
                        <p class="text-sm font-bold">Bengkel Koding</p>
                        <p class="mt-1 text-[11px] text-indigo-200">Sistem Informasi Poliklinik</p>
                    </div>
                </div>

                <div class="relative py-12">
                    <span class="mb-7 inline-flex size-16 items-center justify-center rounded-2xl border border-indigo-300/20 bg-white/5 text-indigo-200">
                        <x-menu-icon name="clinic" class="size-9" />
                    </span>
                    <h2 class="text-4xl font-bold leading-tight tracking-tight xl:text-5xl">Pendaftaran<br>Pasien.</h2>
                    <p class="mt-5 max-w-64 text-sm leading-7 text-indigo-200">Buat akun untuk mendaftar pemeriksaan.</p>
                </div>

                <div class="relative divide-y divide-white/10 border-t border-white/10 text-sm text-indigo-100">
                    <div class="flex items-center gap-3 py-4"><x-menu-icon name="registration" class="text-indigo-300" /><span>Pendaftaran poli</span></div>
                    <div class="flex items-center gap-3 py-4"><x-menu-icon name="schedule" class="text-indigo-300" /><span>Jadwal dokter</span></div>
                    <div class="flex items-center gap-3 pt-4"><x-menu-icon name="history" class="text-indigo-300" /><span>Riwayat pemeriksaan</span></div>
                </div>
            </section>

            <section class="flex items-center justify-center px-6 py-10 sm:px-10 lg:px-12" aria-labelledby="register-title">
                <div class="w-full max-w-xl">
                    <a href="{{ route('home') }}" class="mb-8 flex w-fit items-center gap-3 lg:hidden">
                        <img src="{{ asset('bengkel-koding.png') }}" alt="Logo Bengkel Koding" width="40" height="40" class="size-10 object-contain">
                        <div><p class="text-base font-bold">Poliklinik</p><p class="mt-0.5 text-xs text-slate-500">Bengkel Koding</p></div>
                    </a>
                    <div class="mb-7">
                        <h1 id="register-title" class="text-3xl font-bold tracking-tight">Daftar pasien</h1>
                        <p class="mt-3 text-sm leading-6 text-slate-500">Lengkapi data untuk membuat akun.</p>
                    </div>

                    @if($errors->any())
                        <div id="register-errors" role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm leading-6 text-red-700">
                            <ul class="list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
                        @csrf
                        <fieldset class="grid min-w-0 grid-cols-1 gap-4 sm:grid-cols-2">
                            <legend class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-400">Data pasien</legend>
                            <div class="sm:col-span-2">
                                <label for="nama" class="mb-2 block text-sm font-semibold text-slate-700">Nama lengkap</label>
                                <input class="field min-h-12 rounded-xl" id="nama" name="nama" autocomplete="name" value="{{ old('nama') }}" maxlength="255" placeholder="Nama sesuai KTP" required autofocus @if($errors->has('nama')) aria-invalid="true" aria-describedby="register-errors" @endif>
                            </div>
                            <div>
                                <label for="no_ktp" class="mb-2 block text-sm font-semibold text-slate-700">NIK</label>
                                <input class="field min-h-12 rounded-xl" id="no_ktp" name="no_ktp" inputmode="numeric" pattern="[0-9]{16}" minlength="16" maxlength="16" value="{{ old('no_ktp') }}" placeholder="16 digit NIK" required @if($errors->has('no_ktp')) aria-invalid="true" aria-describedby="register-errors" @endif>
                            </div>
                            <div>
                                <label for="no_hp" class="mb-2 block text-sm font-semibold text-slate-700">Nomor HP</label>
                                <input class="field min-h-12 rounded-xl" id="no_hp" name="no_hp" type="tel" autocomplete="tel" pattern="[0-9]{10,15}" maxlength="15" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" required @if($errors->has('no_hp')) aria-invalid="true" aria-describedby="register-errors" @endif>
                            </div>
                            <div class="sm:col-span-2">
                                <label for="alamat" class="mb-2 block text-sm font-semibold text-slate-700">Alamat</label>
                                <textarea class="field min-h-20 resize-y rounded-xl" id="alamat" name="alamat" autocomplete="street-address" rows="2" maxlength="255" placeholder="Alamat tempat tinggal" required @if($errors->has('alamat')) aria-invalid="true" aria-describedby="register-errors" @endif>{{ old('alamat') }}</textarea>
                            </div>
                        </fieldset>

                        <fieldset class="grid min-w-0 grid-cols-1 gap-4 border-t border-slate-100 pt-4 sm:grid-cols-2">
                            <legend class="pr-3 text-xs font-semibold uppercase tracking-wider text-slate-400">Akun</legend>
                            <div class="sm:col-span-2">
                                <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                                <input class="field min-h-12 rounded-xl" id="email" name="email" type="email" autocomplete="username" maxlength="255" value="{{ old('email') }}" placeholder="nama@email.com" required @if($errors->has('email')) aria-invalid="true" aria-describedby="register-errors" @endif>
                            </div>
                            @foreach(['password' => ['Kata sandi', 'Minimal 8 karakter'], 'password_confirmation' => ['Konfirmasi kata sandi', 'Ulangi kata sandi']] as $name => [$label, $placeholder])
                                <div>
                                    <label for="{{ $name }}" class="mb-2 block text-sm font-semibold text-slate-700">{{ $label }}</label>
                                    <div class="relative">
                                        <input class="field min-h-12 rounded-xl pr-20" id="{{ $name }}" name="{{ $name }}" type="password" autocomplete="new-password" minlength="8" maxlength="72" placeholder="{{ $placeholder }}" required @if($errors->has($name)) aria-invalid="true" aria-describedby="register-errors" @endif>
                                        <button type="button" data-toggle-password="{{ $name }}" aria-controls="{{ $name }}" aria-pressed="false" aria-label="Tampilkan {{ mb_strtolower($label) }}" class="absolute inset-y-1 right-1 rounded-lg px-2 text-xs font-semibold text-slate-500 transition hover:bg-slate-50 hover:text-indigo-700 focus-visible:outline-2 focus-visible:outline-indigo-600">Lihat</button>
                                    </div>
                                </div>
                            @endforeach
                        </fieldset>

                        <button type="submit" class="btn-primary min-h-12 w-full justify-between rounded-xl px-5">
                            Buat akun <span aria-hidden="true" class="text-lg font-normal">→</span>
                        </button>
                    </form>

                    <p class="mt-6 border-t border-slate-100 pt-5 text-center text-sm text-slate-500">
                        Sudah memiliki akun?
                        <a href="{{ route('login') }}" class="ml-1 rounded font-semibold text-indigo-700 underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-indigo-600">Masuk</a>
                    </p>
                </div>
            </section>
        </div>
        <p class="text-center text-[11px] text-slate-400">Poliklinik · Bengkel Koding</p>
    </main>
</body>
</html>
