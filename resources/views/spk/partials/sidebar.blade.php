<aside class="no-print w-full shrink-0 border-b border-gray-200 bg-white lg:sticky lg:top-0 lg:h-screen lg:w-64 lg:border-b-0 lg:border-r">
    <div class="flex h-full flex-col justify-between p-4">
        <div>
            {{-- Brand --}}
            <div class="mb-5 border-b border-gray-200 pb-4">
                <div class="flex items-center gap-2.5">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-600 text-sm font-bold text-white">
                        SPK
                    </div>
                    <div>
                        <h1 class="text-sm font-bold text-gray-900">SPK Motor TOPSIS</h1>
                        <p class="text-xs text-gray-500">Sistem Pendukung Keputusan</p>
                    </div>
                </div>
            </div>

            {{-- Menu List --}}
            <nav aria-label="Menu Utama" class="grid grid-cols-2 gap-1 sm:grid-cols-3 lg:grid-cols-1">
                <button type="button" data-tab-btn="ringkasan"
                    class="nav-btn flex items-center gap-2.5 rounded-md px-3 py-2 text-left text-sm font-medium text-gray-700 hover:bg-gray-100">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Ringkasan</span>
                </button>

                <button type="button" data-tab-btn="matriks"
                    class="nav-btn flex items-center gap-2.5 rounded-md px-3 py-2 text-left text-sm font-medium text-gray-700 hover:bg-gray-100">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                    <span>Matriks Nilai (X)</span>
                </button>

                <button type="button" data-tab-btn="kriteria"
                    class="nav-btn flex items-center justify-between rounded-md px-3 py-2 text-left text-sm font-medium text-gray-700 hover:bg-gray-100">
                    <span class="flex items-center gap-2.5">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                        </svg>
                        <span>Kriteria &amp; Bobot</span>
                    </span>
                    <span class="rounded bg-gray-100 px-1.5 py-0.5 text-xs text-gray-600">{{ $criteria->count() }}</span>
                </button>

                <button type="button" data-tab-btn="alternatif"
                    class="nav-btn flex items-center justify-between rounded-md px-3 py-2 text-left text-sm font-medium text-gray-700 hover:bg-gray-100">
                    <span class="flex items-center gap-2.5">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <span>Alternatif Motor</span>
                    </span>
                    <span class="rounded bg-gray-100 px-1.5 py-0.5 text-xs text-gray-600">{{ $alternatives->count() }}</span>
                </button>

                <button type="button" data-tab-btn="hasil"
                    class="nav-btn flex items-center gap-2.5 rounded-md px-3 py-2 text-left text-sm font-medium text-gray-700 hover:bg-gray-100">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Hasil &amp; Detail TOPSIS</span>
                </button>

                <button type="button" data-tab-btn="uji-bobot"
                    class="nav-btn flex items-center gap-2.5 rounded-md px-3 py-2 text-left text-sm font-medium text-gray-700 hover:bg-gray-100">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                    </svg>
                    <span>Uji Perubahan Bobot</span>
                </button>

                @if(auth()->user()?->role === 'admin')
                    <button type="button" data-tab-btn="akun"
                        class="nav-btn flex items-center justify-between rounded-md px-3 py-2 text-left text-sm font-medium text-gray-700 hover:bg-gray-100">
                        <span class="flex items-center gap-2.5">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span>Persetujuan Akun</span>
                        </span>
                        @if($pendingUsersCount > 0)
                            <span class="rounded bg-amber-100 px-1.5 py-0.5 text-xs font-semibold text-amber-800">{{ $pendingUsersCount }}</span>
                        @endif
                    </button>
                @endif
            </nav>
        </div>

        {{-- Sidebar Footer --}}
        <div class="mt-6 space-y-3 border-t border-gray-200 pt-4">
            <div class="surface-muted hidden rounded-md border border-gray-200 bg-gray-50 p-3 lg:block">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-gray-500">Rekomendasi Utama</p>
                <p class="mt-1 truncate text-sm font-semibold text-gray-900">
                    {{ $topRank ? ($topRank['kode'] . ' — ' . $topRank['nama']) : 'Belum ada data' }}
                </p>
                @if($topRank)
                    <p class="mt-0.5 text-xs text-gray-600">Nilai V: <span class="font-semibold text-blue-600">{{ number_format($topRank['nilai_v'], 4) }}</span></p>
                @endif
            </div>

            @auth
                <div class="surface-muted flex items-center justify-between gap-2 rounded-md border border-gray-200 bg-gray-50 p-3">
                    <div class="min-w-0">
                        <p class="truncate text-xs font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                        <span class="mt-0.5 inline-block rounded px-1.5 py-0.5 text-[10px] font-semibold uppercase {{ auth()->user()->role === 'admin' ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800' }}">
                            {{ auth()->user()->role }}
                        </span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 hover:bg-red-100">
                            Keluar
                        </button>
                    </form>
                </div>
            @endauth

            {{-- Theme Toggle (Bottom Left Sidebar) --}}
            <button type="button" id="sidebar-theme-btn" onclick="toggleTheme()"
                class="surface-muted flex w-full items-center justify-between rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-xs font-medium text-gray-700 hover:bg-gray-100"
                title="Ganti Tema Terang / Gelap">
                <span class="flex items-center gap-2">
                    <svg id="theme-icon-sun" class="h-4 w-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg id="theme-icon-moon" class="hidden h-4 w-4 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                    <span id="theme-toggle-label">Mode Terang</span>
                </span>
                <span class="text-[10px] text-gray-500">Tema</span>
            </button>
        </div>
    </div>
</aside>
