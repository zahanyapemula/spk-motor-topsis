{{-- TOP HEADER BAR --}}
<header class="no-print surface-card mb-5 flex flex-col gap-3 rounded-lg border border-gray-200 bg-white px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h2 id="page-title" class="text-xl font-bold text-gray-900">Ringkasan Dashboard</h2>
        <p id="page-subtitle" class="mt-0.5 text-sm text-gray-500">Kelola data, hitung rekomendasi, dan uji bobot secara dinamis.</p>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        <form method="POST" action="{{ route('topsis.calculate') }}">
            @csrf
            <button type="submit" class="inline-flex items-center gap-1.5 rounded-md bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                Hitung TOPSIS
            </button>
        </form>

        {{-- Dropdown Download / Cetak --}}
        <div class="relative" id="download-dropdown-wrapper">
            <button type="button" id="download-dropdown-btn" onclick="toggleDownloadMenu()"
                class="surface-muted inline-flex items-center gap-1.5 rounded-md border border-gray-300 bg-white px-3.5 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                <span>Unduh / Cetak</span>
                <svg class="h-3.5 w-3.5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div id="download-dropdown-menu"
                class="surface-card absolute right-0 z-30 mt-1.5 hidden w-48 rounded-md border border-gray-200 bg-white py-1 shadow-lg">
                <a href="{{ route('report.pdf') }}"
                    class="flex items-center justify-between px-3.5 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50">
                    <span>Export PDF</span>
                    <span class="rounded bg-red-50 px-1.5 py-0.5 text-[10px] font-semibold text-red-700">.pdf</span>
                </a>
                <a href="{{ route('report.excel') }}"
                    class="flex items-center justify-between px-3.5 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50">
                    <span>Export Excel</span>
                    <span class="rounded bg-emerald-50 px-1.5 py-0.5 text-[10px] font-semibold text-emerald-700">.xlsx</span>
                </a>
                <a href="{{ route('report.csv') }}"
                    class="flex items-center justify-between px-3.5 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50">
                    <span>Export CSV</span>
                    <span class="rounded bg-emerald-50 px-1.5 py-0.5 text-[10px] font-semibold text-emerald-700">.csv</span>
                </a>
                <div class="my-1 border-t border-gray-200"></div>
                <a href="{{ route('report.print') }}" target="_blank"
                    class="flex items-center justify-between px-3.5 py-2 text-xs font-medium text-gray-700 hover:bg-gray-50">
                    <span>Cetak Halaman</span>
                    <span class="text-[10px] text-gray-500">Print</span>
                </a>
            </div>
        </div>

        @if(auth()->user()?->role === 'admin')
            <form method="POST" action="{{ route('preset.reset') }}" onsubmit="return confirm('Kembalikan seluruh data ke preset penelitian awal?')">
                @csrf
                <button type="submit" class="inline-flex items-center rounded-md border border-amber-300 bg-amber-50 px-3 py-2 text-xs font-medium text-amber-800 hover:bg-amber-100">
                    Reset Preset
                </button>
            </form>
        @endif
    </div>
</header>

{{-- PRINT MODE BANNER --}}
@if($isPrintMode)
    <div class="no-print mb-5 flex items-center justify-between rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
        <div>
            <p class="font-semibold">Mode Laporan Cetak</p>
            <p class="text-xs">Klik tombol di samping jika dialog cetak tidak terbuka otomatis.</p>
        </div>
        <button type="button" onclick="window.print()" class="rounded-md bg-blue-600 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-blue-700">
            Cetak Sekarang
        </button>
    </div>
@endif

{{-- FLASH MESSAGES --}}
@if(session('success'))
    <div class="no-print mb-5 flex items-center justify-between rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
        <span>{{ session('success') }}</span>
        <button type="button" onclick="this.parentElement.remove()" class="font-bold text-emerald-600 hover:text-emerald-800">&times;</button>
    </div>
@endif

@if($errors->any())
    <div class="no-print mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        <p class="mb-1 font-semibold">Terjadi kesalahan input:</p>
        <ul class="list-disc space-y-0.5 pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
