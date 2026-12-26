<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1e1b4b">
    <title>Masuk — Poliklinik</title>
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

        <div class="grid overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-[0_24px_80px_-32px_rgba(15,23,42,0.25)] lg:min-h-[640px] lg:grid-cols-[0.9fr_1.1fr]">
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
                    <h2 class="text-4xl font-bold leading-tight tracking-tight xl:text-5xl">Layanan<br>Poliklinik.</h2>
                    <p class="mt-5 max-w-64 text-sm leading-7 text-indigo-200">Pendaftaran dan pemeriksaan pasien.</p>
                </div>

                <div class="relative divide-y divide-white/10 border-t border-white/10 text-sm text-indigo-100">
                    <div class="flex items-center gap-3 py-4"><x-menu-icon name="registration" class="text-indigo-300" /><span>Pendaftaran poli</span></div>
                    <div class="flex items-center gap-3 py-4"><x-menu-icon name="schedule" class="text-indigo-300" /><span>Jadwal dokter</span></div>
                    <div class="flex items-center gap-3 pt-4"><x-menu-icon name="history" class="text-indigo-300" /><span>Riwayat pemeriksaan</span></div>
                </div>
            </section>

            <section class="flex items-center justify-center px-6 py-10 sm:px-12 sm:py-14 lg:px-14 xl:px-20" aria-labelledby="login-title">
                <div class="w-full max-w-sm">
                    <a href="{{ route('home') }}" class="mb-10 flex w-fit items-center gap-3 lg:hidden">
                        <img src="{{ asset('bengkel-koding.png') }}" alt="Logo Bengkel Koding" width="40" height="40" class="size-10 object-contain">
                        <div><p class="text-base font-bold">Poliklinik</p><p class="mt-0.5 text-xs text-slate-500">Bengkel Koding</p></div>
                    </a>
                    <div class="mb-8">
                        <h1 id="login-title" class="text-3xl font-bold tracking-tight">Masuk</h1>
                        <p class="mt-3 text-sm leading-6 text-slate-500">Gunakan email dan kata sandi akun Anda.</p>
                    </div>

                    @if(session('success'))
                        <div role="status" class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm leading-6 text-emerald-700">{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                        <div id="login-error" role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm leading-6 text-red-700">{{ $errors->first() }}</div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-5">
                        @csrf
                        <div>
                            <label for="email" class="mb-2.5 block text-sm font-semibold text-slate-700">Email</label>
                            <input class="field min-h-12 rounded-xl" id="email" name="email" type="email" autocomplete="username" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus @if($errors->has('email')) aria-invalid="true" aria-describedby="login-error" @endif>
                        </div>
                        <div>
                            <label for="password" class="mb-2.5 block text-sm font-semibold text-slate-700">Kata sandi</label>
                            <div class="relative">
                                <input class="field min-h-12 rounded-xl pr-24" id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required @if($errors->has('password')) aria-invalid="true" aria-describedby="login-error" @endif>
                                <button type="button" data-toggle-password="password" aria-controls="password" aria-pressed="false" aria-label="Tampilkan kata sandi" class="absolute inset-y-1 right-1 rounded-lg px-3 text-xs font-semibold text-slate-500 transition hover:bg-slate-50 hover:text-indigo-700 focus-visible:outline-2 focus-visible:outline-indigo-600">Lihat</button>
                            </div>
                        </div>
                        <label class="flex w-fit cursor-pointer items-center gap-2.5 text-sm text-slate-600">
                            <input name="remember" type="checkbox" value="1" class="size-4 rounded border-slate-300 accent-indigo-600" @checked(old('remember'))>
                            Ingat saya
                        </label>
                        <button type="submit" class="btn-primary mt-1 min-h-12 w-full justify-between rounded-xl px-5">
                            Masuk <span aria-hidden="true" class="text-lg font-normal">→</span>
                        </button>
                    </form>

                    <div class="mt-8 border-t border-slate-100 pt-6 text-center text-sm">
                        <p class="text-slate-500">Belum memiliki akun?</p>
                        <a href="{{ route('register') }}" class="mt-2 inline-block rounded font-semibold text-indigo-700 underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-indigo-600">Daftar sebagai pasien</a>
                    </div>
                </div>
            </section>
        </div>
        <p class="text-center text-[11px] text-slate-400">Poliklinik · Bengkel Koding</p>
    </main>
</body>
</html>
