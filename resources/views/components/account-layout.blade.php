@props(['user'])
<div class="mx-auto max-w-6xl">
    <section class="relative mb-7 overflow-hidden rounded-2xl bg-linear-to-br from-indigo-700 via-indigo-600 to-violet-600 px-6 py-7 text-white sm:px-8">
        <div class="pointer-events-none absolute -top-20 -right-12 size-64 rounded-full border-40 border-white/5" aria-hidden="true"></div>
        <p class="relative text-[10px] font-bold uppercase tracking-[0.2em] text-indigo-200">Pengaturan Akun</p>
        <h2 class="relative mt-3 text-xl font-bold sm:text-2xl">Akun Anda, dalam kendali Anda.</h2>
        <p class="relative mt-2 max-w-lg text-sm leading-6 text-indigo-100">Lengkapi profil dan kelola password untuk kenyamanan Anda menggunakan layanan Poliklinik.</p>
    </section>
    <div class="grid items-start gap-6 lg:grid-cols-[280px_minmax(0,1fr)]">
        <aside class="panel overflow-hidden">
            <div class="flex flex-col items-center border-b border-slate-100 px-5 py-7 text-center">
                <span class="mb-4 flex size-20 items-center justify-center rounded-2xl bg-linear-to-br from-indigo-100 to-violet-100 text-3xl font-bold text-indigo-700 ring-4 ring-indigo-50">{{ mb_strtoupper(mb_substr($user->nama, 0, 1)) }}</span>
                <h2 class="max-w-full text-lg font-bold wrap-anywhere text-slate-900">{{ $user->nama }}</h2>
                <p class="mt-1 max-w-full text-xs wrap-anywhere text-slate-500">{{ $user->email }}</p>
                <span class="mt-3 rounded-full bg-indigo-50 px-3 py-1 text-[11px] font-semibold text-indigo-700">{{ ucfirst($user->role) }}</span>
            </div>
            <nav class="space-y-2 p-3" aria-label="Pengaturan akun">
                <a href="{{ route('profile.edit') }}" @if(request()->routeIs('profile.edit')) aria-current="page" @endif @class(['flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition', 'bg-indigo-50 text-indigo-700' => request()->routeIs('profile.edit'), 'text-slate-500 hover:bg-slate-50' => ! request()->routeIs('profile.edit')])>
                    <x-menu-icon name="profile" />
                    Profil Saya
                </a>
                <a href="{{ route('profile.password.edit') }}" @if(request()->routeIs('profile.password.edit')) aria-current="page" @endif @class(['flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition', 'bg-indigo-50 text-indigo-700' => request()->routeIs('profile.password.edit'), 'text-slate-500 hover:bg-slate-50' => ! request()->routeIs('profile.password.edit')])>
                    <x-menu-icon name="password" />
                    Ganti Password
                </a>
            </nav>
            <div class="border-t border-slate-100 px-6 py-4"><a href="{{ route('dashboard') }}" class="text-xs font-medium text-slate-500 hover:text-indigo-600">← Kembali ke dashboard</a></div>
        </aside>
        <div class="min-w-0">{{ $slot }}</div>
    </div>
</div>
