@extends('layouts.admin')

@section('title', 'Laporan')

@section('content')
<div class="flex min-h-screen bg-slate-50">

    {{-- SIDEBAR --}}
    <aside class="hidden w-64 shrink-0 border-r border-slate-200 bg-white lg:flex lg:flex-col">
        <div class="flex h-20 items-center gap-3 border-b border-slate-200 px-6">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m9-9H3"/>
                </svg>
            </div>
            <div>
                <h1 class="font-semibold text-slate-900">SPK Smartphone</h1>
                <p class="text-xs text-slate-500">Admin Panel</p>
            </div>
        </div>

        <nav class="flex-1 space-y-1 px-4 py-6">
            <a href="/admin/dashboard"
                class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
                <span>⌂</span> Dashboard
            </a>

            <a href="/admin/smartphone"
                class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
                <span>▣</span> Manajemen Smartphone
            </a>

            <a href="/admin/kriteria"
                class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
                <span>☷</span> Manajemen Kriteria
            </a>

            <a href="/admin/profil-ahp"
                class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
                <span>⚖</span> Profil & Bobot AHP
            </a>

            <a href="/admin/riwayat"
                class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
                <span>◷</span> Riwayat Rekomendasi
            </a>

            <a href="/admin/feedback"
                class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
                <span>◉</span> Feedback Pengguna
            </a>

            <a href="/admin/pengguna"
                class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
                <span>♙</span> Manajemen Pengguna
            </a>

            <a href="/admin/laporan"
                class="flex items-center gap-3 rounded-lg bg-blue-50 px-3 py-3 text-sm font-medium text-blue-700">
                <span>▤</span> Laporan
            </a>

            <a href="/admin/pengaturan"
                class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
                <span>⚙</span> Pengaturan
            </a>
        </nav>

        <div class="border-t border-slate-200 p-4">
            <a href="/logout"
                class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
                <span>↪</span> Logout
            </a>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="min-w-0 flex-1">

        {{-- TOPBAR --}}
        <header class="flex h-20 items-center justify-between border-b border-slate-200 bg-white px-6 lg:px-8">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Laporan Sistem</h2>
                <p class="text-sm text-slate-500">Ringkasan aktivitas sistem rekomendasi smartphone</p>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden text-right sm:block">
                    <p class="text-sm font-semibold text-slate-800">Administrator</p>
                    <p class="text-xs text-slate-500">Admin</p>
                </div>

                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-700">
                    A
                </div>
            </div>
        </header>

        {{-- CONTENT --}}
        <div class="space-y-6 p-6 lg:p-8">

            {{-- PAGE HEADING --}}
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h3 class="text-xl font-bold text-slate-900">Laporan & Statistik</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Pantau penggunaan sistem dan aktivitas rekomendasi smartphone.
                    </p>
                </div>

                <button onclick="window.print()"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                    <span>▤</span>
                    Cetak / Simpan PDF
                </button>
            </div>

            {{-- FILTER PERIODE --}}
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="mb-4">
                    <h4 class="font-semibold text-slate-900">Filter Periode Laporan</h4>
                    <p class="mt-1 text-sm text-slate-500">
                        Tentukan rentang tanggal untuk menampilkan statistik.
                    </p>
                </div>

                <div class="flex flex-col gap-4 md:flex-row md:items-end">
                    <div class="flex-1">
                        <label for="startDate" class="mb-2 block text-sm font-medium text-slate-700">
                            Tanggal Mulai
                        </label>
                        <input type="date" id="startDate"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    </div>

                    <div class="flex-1">
                        <label for="endDate" class="mb-2 block text-sm font-medium text-slate-700">
                            Tanggal Akhir
                        </label>
                        <input type="date" id="endDate"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    </div>

                    <div class="flex gap-2">
                        <button onclick="applyFilter()"
                            class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                            Terapkan
                        </button>

                        <button onclick="resetFilter()"
                            class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                            Reset
                        </button>
                    </div>
                </div>

                <p id="periodLabel" class="mt-4 text-xs text-slate-500">
                    Menampilkan seluruh data simulasi.
                </p>
            </section>

            {{-- SUMMARY CARDS --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                {{-- TOTAL USERS --}}
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Pengguna</p>
                            <h3 id="totalUsers" class="mt-3 text-3xl font-bold text-slate-900">0</h3>
                            <p class="mt-2 text-xs text-slate-500">Pengguna terdaftar</p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-xl text-blue-600">
                            ♙
                        </div>
                    </div>
                </div>

                {{-- TOTAL RECOMMENDATIONS --}}
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Rekomendasi</p>
                            <h3 id="totalRecommendations" class="mt-3 text-3xl font-bold text-slate-900">0</h3>
                            <p class="mt-2 text-xs text-slate-500">Aktivitas rekomendasi</p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-xl text-indigo-600">
                            ▤
                        </div>
                    </div>
                </div>

                {{-- TOTAL FEEDBACK --}}
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Feedback</p>
                            <h3 id="totalFeedback" class="mt-3 text-3xl font-bold text-slate-900">0</h3>
                            <p class="mt-2 text-xs text-slate-500">Feedback pengguna</p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-xl text-amber-600">
                            ◉
                        </div>
                    </div>
                </div>

                {{-- MOST POPULAR PROFILE --}}
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Profil Terpopuler</p>
                            <h3 id="popularProfile" class="mt-3 text-xl font-bold text-slate-900">-</h3>
                            <p id="popularProfileCount" class="mt-2 text-xs text-slate-500">0 penggunaan</p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-xl text-emerald-600">
                            ★
                        </div>
                    </div>
                </div>

            </section>

            {{-- PROFILE DISTRIBUTION --}}
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-6">
                    <h4 class="font-semibold text-slate-900">Distribusi Profil Kebutuhan</h4>
                    <p class="mt-1 text-sm text-slate-500">
                        Perbandingan jumlah penggunaan masing-masing profil.
                    </p>
                </div>

                <div id="profileDistribution" class="space-y-5">
                    {{-- Render via JavaScript --}}
                </div>
            </section>

            {{-- RECOMMENDATION ACTIVITY --}}
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-5">
                    <h4 class="font-semibold text-slate-900">Aktivitas Rekomendasi</h4>
                    <p class="mt-1 text-sm text-slate-500">
                        Ringkasan aktivitas rekomendasi berdasarkan tanggal.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[600px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50 text-slate-500">
                                <th class="px-4 py-3 font-medium">Tanggal</th>
                                <th class="px-4 py-3 font-medium">Gaming</th>
                                <th class="px-4 py-3 font-medium">Fotografi</th>
                                <th class="px-4 py-3 font-medium">Produktivitas</th>
                                <th class="px-4 py-3 font-medium">Sehari-hari</th>
                                <th class="px-4 py-3 font-medium text-right">Total</th>
                            </tr>
                        </thead>

                        <tbody id="activityTable">
                            {{-- Render via JavaScript --}}
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- REPORT FOOTER --}}
            <div class="text-center text-xs text-slate-400 print:block">
                <p>SPK Smartphone — Sistem Pendukung Keputusan Rekomendasi Smartphone</p>
                <p id="printDate" class="mt-1"></p>
            </div>

        </div>
    </main>
</div>

{{-- PRINT STYLE --}}
<style>
    @media print {
        body {
            background: white !important;
        }

        aside {
            display: none !important;
        }

        header {
            display: none !important;
        }

        button {
            display: none !important;
        }

        input {
            display: none !important;
        }

        main {
            width: 100% !important;
        }

        .shadow-sm {
            box-shadow: none !important;
        }

        .border {
            border-color: #d1d5db !important;
        }

        @page {
            margin: 15mm;
        }
    }
</style>

@endsection

@push('scripts')
<script>
    // ============================================
    // DATA SIMULASI
    // ============================================

    const usersData = [
        {id: 1, registered: '2026-11-01'},
        {id: 2, registered: '2026-11-03'},
        {id: 3, registered: '2026-11-05'},
        {id: 4, registered: '2026-11-07'},
        {id: 5, registered: '2026-11-09'},
        {id: 6, registered: '2026-11-10'},
        {id: 7, registered: '2026-11-12'},
        {id: 8, registered: '2026-11-15'},
        {id: 9, registered: '2026-11-18'},
        {id: 10, registered: '2026-11-20'},
        {id: 11, registered: '2026-11-22'},
        {id: 12, registered: '2026-11-25'}
    ];

    const recommendationData = [
        {date: '2026-11-01', profile: 'Gaming'},
        {date: '2026-11-01', profile: 'Fotografi'},
        {date: '2026-11-02', profile: 'Produktivitas'},
        {date: '2026-11-03', profile: 'Gaming'},
        {date: '2026-11-03', profile: 'Sehari-hari'},
        {date: '2026-11-04', profile: 'Fotografi'},
        {date: '2026-11-05', profile: 'Gaming'},
        {date: '2026-11-05', profile: 'Produktivitas'},
        {date: '2026-11-06', profile: 'Sehari-hari'},
        {date: '2026-11-07', profile: 'Gaming'},
        {date: '2026-11-08', profile: 'Fotografi'},
        {date: '2026-11-08', profile: 'Gaming'},
        {date: '2026-11-09', profile: 'Produktivitas'},
        {date: '2026-11-10', profile: 'Gaming'},
        {date: '2026-11-10', profile: 'Sehari-hari'},
        {date: '2026-11-11', profile: 'Fotografi'},
        {date: '2026-11-12', profile: 'Gaming'},
        {date: '2026-11-12', profile: 'Produktivitas'},
        {date: '2026-11-13', profile: 'Sehari-hari'},
        {date: '2026-11-14', profile: 'Gaming'},
        {date: '2026-11-15', profile: 'Fotografi'},
        {date: '2026-11-15', profile: 'Gaming'},
        {date: '2026-11-16', profile: 'Produktivitas'},
        {date: '2026-11-17', profile: 'Gaming'},
        {date: '2026-11-18', profile: 'Sehari-hari'},
        {date: '2026-11-18', profile: 'Fotografi'},
        {date: '2026-11-19', profile: 'Gaming'},
        {date: '2026-11-20', profile: 'Produktivitas'},
        {date: '2026-11-20', profile: 'Gaming'},
        {date: '2026-11-21', profile: 'Sehari-hari'},
        {date: '2026-11-22', profile: 'Fotografi'},
        {date: '2026-11-23', profile: 'Gaming'},
        {date: '2026-11-24', profile: 'Produktivitas'},
        {date: '2026-11-25', profile: 'Gaming'},
        {date: '2026-11-25', profile: 'Sehari-hari'},
        {date: '2026-11-26', profile: 'Fotografi'},
        {date: '2026-11-27', profile: 'Gaming'},
        {date: '2026-11-28', profile: 'Produktivitas'}
    ];

    const feedbackData = [
        {date: '2026-11-03'},
        {date: '2026-11-05'},
        {date: '2026-11-08'},
        {date: '2026-11-10'},
        {date: '2026-11-12'},
        {date: '2026-11-15'},
        {date: '2026-11-18'},
        {date: '2026-11-20'},
        {date: '2026-11-22'},
        {date: '2026-11-25'},
        {date: '2026-11-26'}
    ];

    const profiles = [
        'Gaming',
        'Fotografi',
        'Produktivitas',
        'Sehari-hari'
    ];

    // ============================================
    // FILTER DATA
    // ============================================

    let currentStart = null;
    let currentEnd = null;

    function filterByDate(data) {
        return data.filter(item => {
            const date = item.date || item.registered;

            if (currentStart && date < currentStart) return false;
            if (currentEnd && date > currentEnd) return false;

            return true;
        });
    }

    function applyFilter() {
        const start = document.getElementById('startDate').value;
        const end = document.getElementById('endDate').value;

        if (start && end && start > end) {
            alert('Tanggal mulai tidak boleh melebihi tanggal akhir.');
            return;
        }

        currentStart = start || null;
        currentEnd = end || null;

        updateReport();
    }

    function resetFilter() {
        document.getElementById('startDate').value = '';
        document.getElementById('endDate').value = '';

        currentStart = null;
        currentEnd = null;

        updateReport();
    }

    // ============================================
    // UPDATE STATISTICS
    // ============================================

    function updateReport() {
        const filteredUsers = filterByDate(usersData);
        const filteredRecommendations = filterByDate(recommendationData);
        const filteredFeedback = filterByDate(feedbackData);

        document.getElementById('totalUsers').textContent =
            filteredUsers.length;

        document.getElementById('totalRecommendations').textContent =
            filteredRecommendations.length;

        document.getElementById('totalFeedback').textContent =
            filteredFeedback.length;

        updateProfileDistribution(filteredRecommendations);
        updateActivityTable(filteredRecommendations);
        updatePeriodLabel();
    }

    // ============================================
    // PROFILE DISTRIBUTION
    // ============================================

    function updateProfileDistribution(data) {
        const container = document.getElementById('profileDistribution');

        const counts = {};
        profiles.forEach(profile => counts[profile] = 0);

        data.forEach(item => {
            if (counts[item.profile] !== undefined) {
                counts[item.profile]++;
            }
        });

        const maxCount = Math.max(...Object.values(counts), 1);

        let popularProfile = '-';
        let popularCount = 0;

        profiles.forEach(profile => {
            if (counts[profile] > popularCount) {
                popularCount = counts[profile];
                popularProfile = profile;
            }
        });

        document.getElementById('popularProfile').textContent =
            popularCount > 0 ? popularProfile : '-';

        document.getElementById('popularProfileCount').textContent =
            popularCount + ' penggunaan';

        container.innerHTML = profiles.map(profile => {
            const count = counts[profile];
            const percentage = data.length > 0
                ? (count / data.length) * 100
                : 0;

            const width = (count / maxCount) * 100;

            return `
                <div>
                    <div class="mb-2 flex items-center justify-between gap-3">
                        <span class="text-sm font-medium text-slate-700">
                            ${profile}
                        </span>

                        <span class="text-sm font-semibold text-slate-900">
                            ${count}
                            <span class="font-normal text-slate-500">
                                (${percentage.toFixed(1)}%)
                            </span>
                        </span>
                    </div>

                    <div class="h-3 w-full overflow-hidden rounded-full bg-slate-100">
                        <div class="h-full rounded-full bg-blue-600 transition-all duration-500"
                            style="width: ${width}%">
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    // ============================================
    // ACTIVITY TABLE
    // ============================================

    function updateActivityTable(data) {
        const container = document.getElementById('activityTable');

        const grouped = {};

        data.forEach(item => {
            if (!grouped[item.date]) {
                grouped[item.date] = {
                    Gaming: 0,
                    Fotografi: 0,
                    Produktivitas: 0,
                    'Sehari-hari': 0
                };
            }

            grouped[item.date][item.profile]++;
        });

        const dates = Object.keys(grouped).sort((a, b) => b.localeCompare(a));

        if (dates.length === 0) {
            container.innerHTML = `
                <tr>
                    <td colspan="6" class="px-4 py-10 text-center text-slate-500">
                        Tidak ada aktivitas rekomendasi pada periode ini.
                    </td>
                </tr>
            `;
            return;
        }

        container.innerHTML = dates.map(date => {
            const item = grouped[date];

            const total =
                item.Gaming +
                item.Fotografi +
                item.Produktivitas +
                item['Sehari-hari'];

            return `
                <tr class="border-b border-slate-100 hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium text-slate-700">
                        ${formatDate(date)}
                    </td>

                    <td class="px-4 py-3 text-slate-600">
                        ${item.Gaming}
                    </td>

                    <td class="px-4 py-3 text-slate-600">
                        ${item.Fotografi}
                    </td>

                    <td class="px-4 py-3 text-slate-600">
                        ${item.Produktivitas}
                    </td>

                    <td class="px-4 py-3 text-slate-600">
                        ${item['Sehari-hari']}
                    </td>

                    <td class="px-4 py-3 text-right font-semibold text-slate-900">
                        ${total}
                    </td>
                </tr>
            `;
        }).join('');
    }

    // ============================================
    // DATE FORMATTING
    // ============================================

    function formatDate(dateString) {
        const [year, month, day] = dateString.split('-');

        return `${day}/${month}/${year}`;
    }

    function updatePeriodLabel() {
        const label = document.getElementById('periodLabel');

        if (currentStart && currentEnd) {
            label.textContent =
                `Periode laporan: ${formatDate(currentStart)} - ${formatDate(currentEnd)}`;
        } else if (currentStart) {
            label.textContent =
                `Laporan sejak ${formatDate(currentStart)}`;
        } else if (currentEnd) {
            label.textContent =
                `Laporan hingga ${formatDate(currentEnd)}`;
        } else {
            label.textContent = 'Menampilkan seluruh data simulasi.';
        }
    }

    // ============================================
    // PRINT DATE
    // ============================================

    const today = new Date();

    document.getElementById('printDate').textContent =
        'Tanggal laporan dicetak: ' +
        today.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });

    // ============================================
    // INITIALIZATION
    // ============================================

    updateReport();
</script>
@endpush