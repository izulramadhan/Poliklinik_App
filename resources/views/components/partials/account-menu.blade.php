<details class="group relative shrink-0" data-account-menu>
    <summary class="flex cursor-pointer list-none items-center gap-3 rounded-xl p-2 transition hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 [&::-webkit-details-marker]:hidden" aria-label="Buka menu akun" aria-controls="account-menu">
        <div class="hidden max-w-40 text-right sm:block">
            <p class="truncate text-sm font-semibold">{{ auth()->user()->nama }}</p>
            <p class="mt-0.5 text-xs text-slate-500">{{ ucfirst(auth()->user()->role) }}</p>
        </div>
        <span class="relative flex size-10 items-center justify-center rounded-full bg-indigo-100 text-sm font-bold text-indigo-700 ring-4 ring-indigo-50">
            {{ mb_strtoupper(mb_substr(auth()->user()->nama, 0, 1)) }}
            <span class="absolute right-0 bottom-0 size-3 rounded-full border-2 border-white bg-emerald-500"></span>
        </span>
        <svg class="size-4 text-slate-400 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
    </summary>
    <div id="account-menu" class="absolute right-0 z-50 mt-3 w-72 max-w-[calc(100vw-2.5rem)] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl shadow-slate-200/60">
        <div class="border-b border-slate-100 bg-indigo-50/60 px-5 py-4">
            <p class="text-[10px] font-bold uppercase tracking-widest text-indigo-500">Akun Poliklinik</p>
            <p class="mt-2 truncate text-sm font-bold text-slate-900">{{ auth()->user()->nama }}</p>
            <p class="mt-1 truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
        </div>
        <nav class="space-y-1 p-2" aria-label="Menu akun">
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 transition hover:bg-indigo-50 focus-visible:outline-indigo-600">
                <span class="step-icon"><x-menu-icon name="profile" /></span>
                <span><span class="block text-sm font-semibold text-slate-800">Profil Saya</span><span class="mt-0.5 block text-xs text-slate-500">Kelola informasi pribadi</span></span>
            </a>
            <a href="{{ route('profile.password.edit') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 transition hover:bg-indigo-50 focus-visible:outline-indigo-600">
                <span class="step-icon"><x-menu-icon name="password" /></span>
                <span><span class="block text-sm font-semibold text-slate-800">Ganti Password</span><span class="mt-0.5 block text-xs text-slate-500">Jaga keamanan akun Anda</span></span>
            </a>
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100 p-2">
            @csrf
            <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                <x-menu-icon name="logout" />
                Keluar dari akun
            </button>
        </form>
    </div>
</details>
