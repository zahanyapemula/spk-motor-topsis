@extends('layouts.spk')

@section('title', 'SPK Motor — TOPSIS Dashboard')

@section('content')
@php
    $isPrintMode = request()->routeIs('report.print');
    $topRank = $calculation['ranking'][0] ?? null;
    $totalBobot = (float) $criteria->sum('bobot');
    $totalBobotDesimal = (float) $criteria->sum('bobot_desimal');
@endphp

<div id="spk-app" data-print-mode="{{ $isPrintMode ? '1' : '0' }}" class="flex min-h-screen flex-col lg:flex-row">
    {{-- Sidebar / Navbar --}}
    @include('spk.partials.sidebar')

    {{-- Main Content --}}
    <div class="flex-1">
        <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
            {{-- Topbar & Alerts --}}
            @include('spk.partials.topbar')

            {{-- Menu Panels --}}
            @include('spk.partials.ringkasan')
            @include('spk.partials.matriks')
            @include('spk.partials.kriteria')
            @include('spk.partials.alternatif')
            @include('spk.partials.hasil')
            @include('spk.partials.uji-bobot')
            @if(auth()->user()?->role === 'admin')
                @include('admin.persetujuan-akun')
            @endif

            <footer class="mt-6 border-t border-gray-200 pt-4 text-center text-xs text-gray-500">
                Sistem Pendukung Keputusan Pemilihan Sepeda Motor — Metode TOPSIS
            </footer>
        </div>
    </div>
</div>

@include('spk.partials.modals')
@endsection

@push('scripts')
<script>
    const isPrintMode = document.getElementById('spk-app')?.dataset.printMode === '1';

    document.querySelectorAll('.progress-bar').forEach(bar => {
        const w = bar.dataset.width;
        if (w !== undefined) bar.style.width = w + '%';
    });

    const tabMeta = {
        ringkasan: {
            title: 'Ringkasan Dashboard',
            subtitle: 'Gambaran umum alternatif, kriteria, dan rekomendasi utama TOPSIS.'
        },
        matriks: {
            title: 'Matriks Nilai Alternatif (X)',
            subtitle: 'Input dan simpan nilai aktual setiap motor terhadap masing-masing kriteria.'
        },
        kriteria: {
            title: 'Kriteria & Bobot',
            subtitle: 'Kelola kriteria penilaian, atribut Cost/Benefit, dan bobot kepentingan.'
        },
        alternatif: {
            title: 'Alternatif Motor',
            subtitle: 'Kelola daftar kandidat sepeda motor yang akan dibandingkan.'
        },
        hasil: {
            title: 'Hasil & Detail TOPSIS',
            subtitle: 'Peringkat akhir beserta matriks normalisasi R, terbobot Y, dan solusi ideal.'
        },
        'uji-bobot': {
            title: 'Uji Perubahan Bobot (Sensitivity Analysis)',
            subtitle: 'Simulasi skenario bobot untuk mengamati kestabilan peringkat tanpa mengubah bobot utama.'
        },
        akun: {
            title: 'Persetujuan Akun Mahasiswa',
            subtitle: 'Kelola dan setujui pendaftaran akun mahasiswa baru sebelum dapat masuk ke sistem.'
        }
    };

    function switchTab(tabName) {
        if (isPrintMode) return;

        document.querySelectorAll('.tab-panel').forEach(panel => {
            panel.classList.toggle('hidden', panel.id !== 'tab-' + tabName);
        });

        document.querySelectorAll('.nav-btn').forEach(btn => {
            const active = btn.dataset.tabBtn === tabName;
            btn.classList.toggle('bg-blue-50', active);
            btn.classList.toggle('text-blue-700', active);
            btn.classList.toggle('font-semibold', active);
            btn.classList.toggle('nav-btn-active', active);
            btn.classList.toggle('text-gray-700', !active);
            btn.classList.toggle('hover:bg-gray-100', !active);
        });

        const meta = tabMeta[tabName] || tabMeta.ringkasan;
        document.getElementById('page-title').textContent = meta.title;
        document.getElementById('page-subtitle').textContent = meta.subtitle;

        try {
            localStorage.setItem('spk_active_tab', tabName);
        } catch (e) {}
    }

    document.querySelectorAll('.nav-btn').forEach(btn => {
        btn.addEventListener('click', () => switchTab(btn.dataset.tabBtn));
    });

    function openModal(id) {
        const el = document.getElementById(id);
        el.classList.remove('hidden');
        el.classList.add('flex');
    }

    function closeModal(id) {
        const el = document.getElementById(id);
        el.classList.add('hidden');
        el.classList.remove('flex');
    }

    function openEditCriteria(btn) {
        const data = JSON.parse(btn.dataset.item || '{}');
        document.getElementById('form-edit-criteria').action = data.url;
        document.getElementById('edit-c-kode').value = data.kode || '';
        document.getElementById('edit-c-nama').value = data.nama || '';
        document.getElementById('edit-c-atribut').value = data.atribut || 'cost';
        document.getElementById('edit-c-tipe').value = data.tipe_input || 'angka';
        document.getElementById('edit-c-bobot').value = data.bobot || '';
        openModal('modal-edit-criteria');
    }

    function openEditAlternative(btn) {
        const data = JSON.parse(btn.dataset.item || '{}');
        document.getElementById('form-edit-alternative').action = data.url;
        document.getElementById('edit-a-kode').value = data.kode || '';
        document.getElementById('edit-a-nama').value = data.nama || '';
        document.getElementById('edit-a-varian').value = data.varian || '';
        document.getElementById('edit-a-keterangan').value = data.keterangan || '';
        openModal('modal-edit-alternative');
    }

    function applyWeightPreset(name, mode) {
        const nameInput = document.getElementById('sim-nama-skenario');
        if (nameInput) nameInput.value = name;

        document.querySelectorAll('.sim-weight-input').forEach(inp => {
            const atr = inp.dataset.simAtribut;
            const tipe = inp.dataset.simTipe;
            if (mode === 'equal') {
                inp.value = '1';
            } else if (mode === 'cost') {
                inp.value = atr === 'cost' ? '5' : '1';
            } else if (mode === 'comfort') {
                inp.value = tipe === 'skor_1_5' ? '5' : '1';
            }
        });
    }

    if (!isPrintMode) {
        let savedTab = 'ringkasan';
        try {
            const stored = localStorage.getItem('spk_active_tab');
            if (stored && tabMeta[stored]) savedTab = stored;
        } catch (e) {}
        switchTab(savedTab);
    } else {
        window.addEventListener('load', () => {
            setTimeout(() => window.print(), 250);
        });
    }

    function toggleDownloadMenu() {
        const menu = document.getElementById('download-dropdown-menu');
        if (menu) menu.classList.toggle('hidden');
    }

    document.addEventListener('click', (e) => {
        const wrapper = document.getElementById('download-dropdown-wrapper');
        const menu = document.getElementById('download-dropdown-menu');
        if (wrapper && menu && !wrapper.contains(e.target)) {
            menu.classList.add('hidden');
        }
    });

    function syncThemeUI() {
        const isDark = document.documentElement.classList.contains('dark-mode');
        const sun = document.getElementById('theme-icon-sun');
        const moon = document.getElementById('theme-icon-moon');
        const label = document.getElementById('theme-toggle-label');
        if (!sun || !moon || !label) return;

        // Matahari saat Mode Terang, Bulan saat Mode Gelap
        sun.classList.toggle('hidden', isDark);
        moon.classList.toggle('hidden', !isDark);
        label.textContent = isDark ? 'Mode Gelap' : 'Mode Terang';
    }

    function toggleTheme() {
        const willBeDark = !document.documentElement.classList.contains('dark-mode');
        document.documentElement.classList.toggle('dark-mode', willBeDark);
        try {
            localStorage.setItem('spk_theme', willBeDark ? 'dark' : 'light');
        } catch (e) {}
        syncThemeUI();
    }

    syncThemeUI();
</script>
@endpush
