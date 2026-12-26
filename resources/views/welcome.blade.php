<!DOCTYPE html>
<html lang="id" class="scroll-smooth motion-reduce:scroll-auto">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1e1b4b">
    <meta name="description" content="Pendaftaran poli secara online. Pilih jadwal dokter, dapatkan nomor antrean, dan lihat riwayat pemeriksaan melalui akun pasien Poliklinik.">
    <title>Poliklinik — Pendaftaran & Pemeriksaan Pasien</title>
    <link rel="icon" href="{{ asset('bengkel-koding.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-svh flex-col bg-white font-sans text-slate-900 antialiased">
    <a href="#konten" class="sr-only rounded-lg bg-indigo-950 px-4 py-3 text-sm text-white focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50">Lewati ke konten</a>
    <header class="border-b border-slate-100 bg-white">
        <div class="mx-auto flex min-h-24 max-w-7xl items-center justify-between gap-6 px-5 sm:px-8 lg:px-12">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3 rounded-lg focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-indigo-600" aria-label="Poliklinik — halaman awal">
                <img src="{{ asset('bengkel-koding.png') }}" alt="" width="44" height="44" class="size-11 object-contain">
                <div><p class="text-lg font-bold tracking-tight text-indigo-950">Poliklinik</p><p class="mt-0.5 text-[11px] font-medium text-slate-500">Bengkel Koding</p></div>
            </a>
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="inline-flex min-h-11 shrink-0 items-center gap-3 rounded-xl bg-indigo-950 px-5 text-sm font-semibold text-white transition hover:bg-indigo-900 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-indigo-600">
                {{ auth()->check() ? 'Dashboard' : 'Masuk' }} <span aria-hidden="true">→</span>
            </a>
        </div>
    </header>

    <main id="konten" class="flex flex-1 flex-col">
        <section class="flex flex-1 items-center overflow-hidden bg-[#f0f5f4]" aria-labelledby="hero-title">
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-12 sm:px-8 sm:py-16 lg:grid-cols-[1.05fr_1fr] lg:gap-14 lg:px-12 lg:py-20">
                <div>
                    <p class="mb-6 flex items-center gap-2.5 text-[11px] font-semibold uppercase tracking-[0.16em] text-teal-800"><x-menu-icon name="clinic" /> Poliklinik Bengkel Koding</p>
                    <h1 id="hero-title" class="max-w-xl text-4xl font-bold leading-[1.15] tracking-tight text-indigo-950 sm:text-5xl xl:text-6xl">Pendaftaran poli<br><span class="text-teal-700">secara online.</span></h1>
                    <p class="mt-6 max-w-md text-sm leading-7 text-slate-600 sm:text-base sm:leading-8">Pilih poli dan jadwal dokter, dapatkan nomor antrean, lalu lihat hasil pemeriksaan melalui akun pasien.</p>
                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="inline-flex min-h-12 items-center justify-center gap-5 rounded-xl bg-indigo-950 px-6 text-sm font-semibold text-white transition hover:bg-indigo-900 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-indigo-600">
                            {{ auth()->check() ? 'Buka dashboard' : 'Daftar pasien' }} <span aria-hidden="true">→</span>
                        </a>
                        <button type="button" data-registration-guide-open aria-haspopup="dialog" aria-controls="registration-guide" class="inline-flex min-h-12 items-center gap-2 rounded-xl px-2 text-sm font-semibold text-indigo-950 underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-indigo-600">Cara mendaftar <span aria-hidden="true">↗&#xfe0e;</span></button>
                    </div>
                    <div class="mt-10 flex items-center gap-3 border-t border-teal-900/10 pt-6">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-white text-teal-700"><x-menu-icon name="schedule" /></span>
                        <p class="text-xs leading-6 text-slate-600">Pendaftaran pemeriksaan mengikuti<br><span class="font-semibold text-slate-800">jadwal praktik dokter.</span></p>
                    </div>
                </div>

                <figure class="relative">
                    <div class="relative overflow-hidden rounded-[28px] bg-slate-200">
                        <img src="{{ asset('poliklinik-consultation.jpg') }}" alt="Dokter berkonsultasi dengan pasien di ruang pemeriksaan" width="1200" height="782" fetchpriority="high" class="aspect-[5/4] w-full object-cover object-center lg:aspect-[1.05/1]">
                        <div class="pointer-events-none absolute inset-0 bg-linear-to-t from-indigo-950/85 via-transparent to-transparent" aria-hidden="true"></div>
                        <figcaption class="absolute inset-x-0 bottom-0 p-6 text-white sm:p-8">
                            <span class="mb-3 flex size-10 items-center justify-center rounded-xl border border-white/30 bg-white/10"><x-menu-icon name="doctor" /></span>
                            <p class="text-xl font-bold">Pelayanan Poliklinik</p>
                            <p class="mt-2 text-xs leading-6 text-white/80">Pendaftaran · Pemeriksaan · Riwayat pasien</p>
                        </figcaption>
                    </div>
                </figure>
            </div>
        </section>

    </main>

    <dialog id="registration-guide" aria-labelledby="registration-guide-title" aria-describedby="registration-guide-description" class="m-auto max-h-[calc(100svh_-_3rem)] w-[calc(100%_-_2rem)] max-w-xl overflow-y-auto rounded-3xl border-0 bg-white p-0 text-slate-900 shadow-2xl backdrop:bg-slate-950/50 backdrop:backdrop-blur-sm">
        <div class="flex items-start justify-between gap-4 border-b border-slate-100 p-6 sm:p-8">
            <div>
                <span class="mb-4 flex size-11 items-center justify-center rounded-xl bg-teal-50 text-teal-700"><x-menu-icon name="registration" /></span>
                <h2 id="registration-guide-title" class="text-2xl font-bold tracking-tight text-indigo-950">Cara mendaftar</h2>
                <p id="registration-guide-description" class="mt-2 text-sm leading-6 text-slate-500">Pendaftaran pemeriksaan melalui akun pasien.</p>
            </div>
            <button type="button" data-registration-guide-close autofocus aria-label="Tutup panduan pendaftaran" class="flex size-9 shrink-0 items-center justify-center rounded-full bg-slate-50 text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" /></svg>
            </button>
        </div>
        <ol class="space-y-6 p-6 sm:p-8">
            <li class="flex gap-4">
                <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-xs font-bold text-indigo-700" aria-hidden="true">01</span>
                <div><h3 class="text-sm font-bold text-indigo-950">Buat akun pasien</h3><p class="mt-2 text-sm leading-7 text-slate-500">Isi nama, NIK, nomor HP, alamat, email, dan kata sandi. Jika sudah memiliki akun, langsung masuk.</p></div>
            </li>
            <li class="flex gap-4">
                <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-xs font-bold text-indigo-700" aria-hidden="true">02</span>
                <div><h3 class="text-sm font-bold text-indigo-950">Pilih poli dan jadwal dokter</h3><p class="mt-2 text-sm leading-7 text-slate-500">Buka menu <span class="font-medium text-slate-700">Pendaftaran Periksa</span>. Pilih poli, jadwal dokter, tanggal kunjungan, dan isi keluhan, lalu kirim pendaftaran.</p></div>
            </li>
            <li class="flex gap-4">
                <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-xs font-bold text-indigo-700" aria-hidden="true">03</span>
                <div><h3 class="text-sm font-bold text-indigo-950">Periksa antrean dan datang sesuai jadwal</h3><p class="mt-2 text-sm leading-7 text-slate-500">Lihat tanggal kunjungan dan nomor antrean di <span class="font-medium text-slate-700">Riwayat Pendaftaran Poli</span>. Setelah diperiksa, buka Detail untuk melihat catatan dokter, obat, dan biaya.</p></div>
            </li>
        </ol>
        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 bg-slate-50/70 px-6 py-5 sm:px-8">
            <button type="button" data-registration-guide-close class="btn-secondary min-h-11 rounded-xl px-5">Tutup</button>
            <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="inline-flex min-h-11 items-center justify-center gap-4 rounded-xl bg-indigo-950 px-5 text-sm font-semibold text-white transition hover:bg-indigo-900 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-indigo-600">{{ auth()->check() ? 'Buka dashboard' : 'Daftar pasien' }} <span aria-hidden="true">→</span></a>
        </div>
    </dialog>

    <footer class="border-t border-slate-100">
        <div class="mx-auto flex max-w-7xl flex-col justify-between gap-4 px-5 py-7 text-xs text-slate-500 sm:flex-row sm:items-center sm:px-8 lg:px-12">
            <p><span class="font-semibold text-indigo-950">Poliklinik</span> <span class="px-2 text-slate-300">/</span> Bengkel Koding</p>
            <p>Azizul Purnama | A11.2024.15796 | DEV 05</p>
        </div>
    </footer>
</body>
</html>
