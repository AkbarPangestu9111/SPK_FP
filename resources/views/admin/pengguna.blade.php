
@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="flex min-h-screen bg-slate-50">



{{-- SIDEBAR ADMIN --}}
<aside class="hidden w-64 shrink-0 border-r border-slate-200 bg-white lg:flex lg:flex-col">
    <div class="flex h-20 items-center gap-3 border-b border-slate-200 px-6">
        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m9-9H3" />
            </svg>
        </div>
        <div>
            <h1 class="text-base font-bold text-slate-800">SPK Smartphone</h1>
            <p class="text-xs text-slate-500">Admin Panel</p>
        </div>
    </div>

    <nav class="flex-1 space-y-1 px-4 py-6">
        <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">Menu Utama</p>

        <a href="/admin/dashboard" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10zm10 8h8V11h-8v10zM3 21h8v-6H3v6zm10-12h8V3h-8v6z" /></svg>
            Dashboard
        </a>

        <a href="/admin/smartphone" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="6" y="2" width="12" height="20" rx="2" /><path stroke-linecap="round" d="M11 18h2" /></svg>
            Manajemen Smartphone
        </a>

        <a href="/admin/kriteria" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 8h6m-6 4h6" /></svg>
            Manajemen Kriteria
        </a>

       {{-- Profil & Bobot AHP --}}
        <a href="/admin/profil-ahp"
            class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor"
                stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M4 6h16M4 12h16M4 18h16M8 4v4m8 2v4m-5 2v4"/>
            </svg>
            <span>Profil & Bobot AHP</span>
        </a>

        <a href="/admin/riwayat" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            Riwayat Rekomendasi
        </a>

        <a href="/admin/feedback" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h6m-9 8l3-3h10a3 3 0 003-3V6a3 3 0 00-3-3H4a3 3 0 00-3 3v14z" />
            </svg>
            Feedback Pengguna
        </a>

        {{-- ACTIVE MENU --}}
        <a href="/admin/pengguna" class="flex items-center gap-3 rounded-lg bg-blue-50 px-3 py-3 text-sm font-semibold text-blue-700">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.196-2.04M17 20H7m10 0v-2c0-.728-.195-1.411-.536-2M7 20H2v-2a3 3 0 015.196-2.04M7 20v-2c0-.728.195-1.411.536-2m0 0a5.002 5.002 0 019.928 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
            Manajemen Pengguna
        </a>

    </nav>

    <div class="border-t border-slate-200 p-4">
        <a href="/logout" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-red-600 transition hover:bg-red-50">
            <span>&gt;]</span>
            Logout
        </a>
    </div>
</aside>



    {{-- MAIN CONTENT --}}
    <main class="min-w-0 flex-1">

        {{-- TOPBAR --}}
        <header class="flex items-center justify-between border-b border-slate-200 bg-white px-6 py-4">
            <div>
                <h2 class="text-lg font-semibold text-slate-800">Manajemen Pengguna</h2>
                <p class="text-sm text-slate-500">Kelola akun pengguna sistem</p>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden text-right sm:block">
                    <p class="text-sm font-semibold text-slate-800">Administrator</p>
                    <p class="text-xs text-slate-500">Admin</p>
                </div>

                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
                    A
                </div>
            </div>
        </header>

        <div class="space-y-6 p-6">

            {{-- PAGE HEADER --}}
            <div>
                <h3 class="text-2xl font-bold text-slate-800">Manajemen Pengguna</h3>
                <p class="mt-1 text-sm text-slate-500">
                    Lihat informasi akun dan kelola status pengguna.
                </p>
            </div>

            {{-- STATISTICS --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

                {{-- TOTAL USERS --}}
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Pengguna</p>
                            <h4 id="totalUsers" class="mt-2 text-3xl font-bold text-slate-800">0</h4>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m14-11a4 4 0 1 0-8 0 4 4 0 0 0 8 0Zm4 11v-2a4 4 0 0 0-3-3.87M18 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- ACTIVE USERS --}}
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Pengguna Aktif</p>
                            <h4 id="activeUsers" class="mt-2 text-3xl font-bold text-slate-800">0</h4>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8 12 3 3 5-6"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- INACTIVE USERS --}}
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Pengguna Nonaktif</p>
                            <h4 id="inactiveUsers" class="mt-2 text-3xl font-bold text-slate-800">0</h4>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-red-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m9 9 6 6m0-6-6 6"/>
                            </svg>
                        </div>
                    </div>
                </div>

            </div>

            {{-- USER TABLE --}}
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                {{-- TABLE HEADER --}}
                <div class="border-b border-slate-200 p-5">
                    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                        <div>
                            <h4 class="font-semibold text-slate-800">Daftar Pengguna</h4>
                            <p class="mt-1 text-sm text-slate-500">
                                Informasi akun yang terdaftar dalam sistem.
                            </p>
                        </div>

                        <div class="flex flex-col gap-3 sm:flex-row">

                            {{-- SEARCH --}}
                            <div class="relative">
                                <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                                    fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <circle cx="11" cy="11" r="8"/>
                                    <path stroke-linecap="round" d="m21 21-4.35-4.35"/>
                                </svg>

                                <input type="text" id="searchUser"
                                    placeholder="Cari nama atau email..."
                                    class="w-full rounded-lg border border-slate-300 py-2 pl-9 pr-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 sm:w-64">
                            </div>

                            {{-- STATUS FILTER --}}
                            <select id="statusFilter"
                                class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-blue-500">
                                <option value="all">Semua Status</option>
                                <option value="active">Aktif</option>
                                <option value="inactive">Nonaktif</option>
                            </select>

                        </div>
                    </div>

                    {{-- DATE FILTER --}}
                    <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center">
                        <div class="flex flex-col gap-1">
                            <label for="startDate" class="text-xs font-medium text-slate-500">Tanggal Mulai</label>
                            <input type="date" id="startDate"
                                class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-blue-500">
                        </div>

                        <div class="flex flex-col gap-1">
                            <label for="endDate" class="text-xs font-medium text-slate-500">Tanggal Akhir</label>
                            <input type="date" id="endDate"
                                class="rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none focus:border-blue-500">
                        </div>

                        <button id="resetFilters"
                            class="mt-0 rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 sm:mt-5">
                            Reset Filter
                        </button>
                    </div>
                </div>

                {{-- TABLE --}}
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1000px] text-left">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-500">No.</th>
                                <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-500">Pengguna</th>
                                <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal Registrasi</th>
                                <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-500">Rekomendasi</th>
                                <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                                <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wider text-slate-500">Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="userTableBody" class="divide-y divide-slate-100">
                        </tbody>
                    </table>
                </div>

                {{-- EMPTY STATE --}}
                <div id="emptyState" class="hidden px-5 py-12 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"/>
                            <path stroke-linecap="round" d="m21 21-4.35-4.35"/>
                        </svg>
                    </div>
                    <p class="mt-3 font-medium text-slate-700">Pengguna tidak ditemukan</p>
                    <p class="mt-1 text-sm text-slate-500">Coba ubah kata kunci atau filter.</p>
                </div>

                {{-- TABLE FOOTER --}}
                <div class="border-t border-slate-200 px-5 py-4">
                    <p id="tableInfo" class="text-sm text-slate-500"></p>
                </div>

            </div>
        </div>
    </main>
</div>

{{-- DETAIL MODAL --}}
<div id="detailModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">

    <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white shadow-xl">

        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Detail Pengguna</h3>
                <p class="mt-1 text-sm text-slate-500">Informasi lengkap akun pengguna</p>
            </div>

            <button onclick="closeDetailModal()"
                class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18"/>
                </svg>
            </button>
        </div>

        <div class="space-y-6 p-6">

            {{-- USER PROFILE --}}
            <div class="flex items-center gap-4">
                <div id="detailAvatar"
                    class="flex h-16 w-16 items-center justify-center rounded-full bg-blue-100 text-xl font-bold text-blue-700">
                </div>

                <div>
                    <h4 id="detailName" class="text-lg font-bold text-slate-800"></h4>
                    <p id="detailEmail" class="text-sm text-slate-500"></p>
                    <div id="detailStatus" class="mt-2"></div>
                </div>
            </div>

            {{-- ACCOUNT INFORMATION --}}
            <div class="rounded-xl border border-slate-200 p-5">
                <h4 class="mb-4 font-semibold text-slate-800">Informasi Akun</h4>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-medium text-slate-500">Nama Lengkap</p>
                        <p id="infoName" class="mt-1 text-sm font-medium text-slate-800"></p>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-slate-500">Email</p>
                        <p id="infoEmail" class="mt-1 break-all text-sm font-medium text-slate-800"></p>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-slate-500">Tanggal Registrasi</p>
                        <p id="infoDate" class="mt-1 text-sm font-medium text-slate-800"></p>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-slate-500">Status Akun</p>
                        <p id="infoStatus" class="mt-1 text-sm font-medium text-slate-800"></p>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-slate-500">Total Rekomendasi</p>
                        <p id="infoRecommendations" class="mt-1 text-sm font-medium text-slate-800"></p>
                    </div>
                </div>
            </div>

            {{-- RECOMMENDATION HISTORY --}}
            <div class="rounded-xl border border-slate-200 p-5">
                <h4 class="mb-4 font-semibold text-slate-800">Riwayat Rekomendasi</h4>

                <div id="detailRecommendationList" class="space-y-3">
                </div>
            </div>

            {{-- FEEDBACK --}}
            <div class="rounded-xl border border-slate-200 p-5">
                <h4 class="mb-3 font-semibold text-slate-800">Feedback Pengguna</h4>

                <p id="detailFeedback" class="text-sm leading-6 text-slate-600"></p>
            </div>

        </div>

        <div class="flex justify-end border-t border-slate-200 px-6 py-4">
            <button onclick="closeDetailModal()"
                class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
                Tutup
            </button>
        </div>
    </div>
</div>

{{-- STATUS CONFIRMATION MODAL --}}
<div id="statusModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4">

    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">

        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-amber-50 text-amber-600">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18.5A2 2 0 0 0 3.54 21h16.92a2 2 0 0 0 1.72-2.5L13.71 3.86a2 2 0 0 0-3.42 0Z"/>
            </svg>
        </div>

        <h3 id="statusModalTitle" class="mt-4 text-lg font-bold text-slate-800"></h3>
        <p id="statusModalMessage" class="mt-2 text-sm leading-6 text-slate-500"></p>

        <div class="mt-6 flex justify-end gap-3">
            <button onclick="closeStatusModal()"
                class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
                Batal
            </button>

            <button id="confirmStatusButton"
                class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Konfirmasi
            </button>
        </div>
    </div>
</div>

{{-- TOAST --}}
<div id="toast"
    class="fixed bottom-5 right-5 z-[60] hidden rounded-xl bg-slate-800 px-5 py-3 text-sm font-medium text-white shadow-lg">
</div>

@endsection

@push('scripts')
<script>
    // ============================================
    // SAMPLE USER DATA
    // ============================================

    let users = [
        {
            id: 1,
            name: 'Andi Pratama',
            email: 'andi@example.com',
            registration: '2026-10-15',
            recommendations: 8,
            status: 'active',
            history: [
                {profile: 'Gaming', date: '2026-11-20', phones: ['POCO X7 Pro', 'iQOO Neo 10', 'Redmi Note 14 Pro+']},
                {profile: 'Produktivitas', date: '2026-11-10', phones: ['Samsung Galaxy A56', 'Xiaomi 14T', 'POCO X7 Pro']},
                {profile: 'Fotografi', date: '2026-10-28', phones: ['Xiaomi 14T', 'Samsung Galaxy A56', 'iQOO Neo 10']}
            ],
            feedback: 'Sistem rekomendasi cukup membantu dalam memilih smartphone sesuai kebutuhan.'
        },
        {
            id: 2,
            name: 'Budi Santoso',
            email: 'budi@example.com',
            registration: '2026-10-20',
            recommendations: 5,
            status: 'active',
            history: [
                {profile: 'Fotografi', date: '2026-11-18', phones: ['Xiaomi 14T', 'Samsung Galaxy A56', 'POCO X7 Pro']},
                {profile: 'Penggunaan Sehari-hari', date: '2026-11-05', phones: ['Samsung Galaxy A56', 'Redmi Note 14 Pro+', 'iQOO Neo 10']}
            ],
            feedback: 'Antarmuka mudah digunakan dan hasil rekomendasi cukup sesuai.'
        },
        {
            id: 3,
            name: 'Citra Maharani',
            email: 'citra@example.com',
            registration: '2026-10-25',
            recommendations: 12,
            status: 'inactive',
            history: [
                {profile: 'Gaming', date: '2026-11-17', phones: ['iQOO Neo 10', 'POCO X7 Pro', 'Xiaomi 14T']},
                {profile: 'Fotografi', date: '2026-11-12', phones: ['Samsung Galaxy A56', 'Xiaomi 14T', 'Redmi Note 14 Pro+']},
                {profile: 'Produktivitas', date: '2026-11-01', phones: ['POCO X7 Pro', 'iQOO Neo 10', 'Samsung Galaxy A56']}
            ],
            feedback: 'Mohon lebih banyak pilihan smartphone dari merek lain.'
        },
        {
            id: 4,
            name: 'Dimas Saputra',
            email: 'dimas@example.com',
            registration: '2026-11-01',
            recommendations: 3,
            status: 'active',
            history: [
                {profile: 'Penggunaan Sehari-hari', date: '2026-11-21', phones: ['Samsung Galaxy A56', 'Xiaomi 14T', 'POCO X7 Pro']}
            ],
            feedback: 'Fitur rekomendasi membantu mempersempit pilihan.'
        },
        {
            id: 5,
            name: 'Eka Putri',
            email: 'eka@example.com',
            registration: '2026-11-05',
            recommendations: 0,
            status: 'active',
            history: [],
            feedback: 'Belum memberikan feedback.'
        },
        {
            id: 6,
            name: 'Fajar Ramadhan',
            email: 'fajar@example.com',
            registration: '2026-11-10',
            recommendations: 6,
            status: 'inactive',
            history: [
                {profile: 'Gaming', date: '2026-11-22', phones: ['POCO X7 Pro', 'iQOO Neo 10', 'Xiaomi 14T']},
                {profile: 'Produktivitas', date: '2026-11-15', phones: ['Samsung Galaxy A56', 'POCO X7 Pro', 'iQOO Neo 10']}
            ],
            feedback: 'Hasil perhitungan cukup baik, tetapi informasi spesifikasi dapat diperjelas.'
        },
        {
            id: 7,
            name: 'Gita Anggraini',
            email: 'gita@example.com',
            registration: '2026-11-15',
            recommendations: 2,
            status: 'active',
            history: [
                {profile: 'Fotografi', date: '2026-11-23', phones: ['Xiaomi 14T', 'Samsung Galaxy A56', 'iQOO Neo 10']}
            ],
            feedback: 'Tampilan hasil cukup menarik.'
        },
        {
            id: 8,
            name: 'Hendra Wijaya',
            email: 'hendra@example.com',
            registration: '2026-11-20',
            recommendations: 1,
            status: 'active',
            history: [
                {profile: 'Gaming', date: '2026-11-25', phones: ['iQOO Neo 10', 'POCO X7 Pro', 'Xiaomi 14T']}
            ],
            feedback: 'Belum memberikan feedback.'
        }
    ];

    // ============================================
    // HELPER FUNCTIONS
    // ============================================

    function formatDate(dateString) {
        if (!dateString) return '-';

        const date = new Date(dateString + 'T00:00:00');

        return date.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });
    }

    function statusBadge(status) {
        if (status === 'active') {
            return `<span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                Aktif
            </span>`;
        }

        return `<span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700">
            <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
            Nonaktif
        </span>`;
    }

    // ============================================
    // STATISTICS
    // ============================================

    function updateStatistics() {
        const total = users.length;
        const active = users.filter(user => user.status === 'active').length;
        const inactive = users.filter(user => user.status === 'inactive').length;

        document.getElementById('totalUsers').textContent = total;
        document.getElementById('activeUsers').textContent = active;
        document.getElementById('inactiveUsers').textContent = inactive;
    }

    // ============================================
    // FILTERING
    // ============================================

    function getFilteredUsers() {
        const search = document.getElementById('searchUser').value.toLowerCase().trim();
        const status = document.getElementById('statusFilter').value;
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;

        return users.filter(user => {
            const matchesSearch =
                user.name.toLowerCase().includes(search) ||
                user.email.toLowerCase().includes(search);

            const matchesStatus =
                status === 'all' || user.status === status;

            const matchesStart =
                !startDate || user.registration >= startDate;

            const matchesEnd =
                !endDate || user.registration <= endDate;

            return matchesSearch && matchesStatus && matchesStart && matchesEnd;
        });
    }

    // ============================================
    // RENDER TABLE
    // ============================================

    function renderUsers() {
        const filteredUsers = getFilteredUsers();
        const tbody = document.getElementById('userTableBody');
        const emptyState = document.getElementById('emptyState');

        tbody.innerHTML = '';

        if (filteredUsers.length === 0) {
            emptyState.classList.remove('hidden');
        } else {
            emptyState.classList.add('hidden');
        }

        filteredUsers.forEach((user, index) => {
            const tr = document.createElement('tr');

            tr.className = 'hover:bg-slate-50 transition-colors';

            tr.innerHTML = `
                <td class="px-5 py-4 text-sm text-slate-500">${index + 1}</td>

                <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-100 text-sm font-semibold text-slate-600">
                            ${user.name.charAt(0).toUpperCase()}
                        </div>

                        <div>
                            <p class="font-medium text-slate-800">${user.name}</p>
                            <p class="mt-0.5 text-xs text-slate-500">${user.email}</p>
                        </div>
                    </div>
                </td>

                <td class="px-5 py-4 text-sm text-slate-600">
                    ${formatDate(user.registration)}
                </td>

                <td class="px-5 py-4">
                    <span class="inline-flex items-center rounded-lg bg-blue-50 px-3 py-1 text-sm font-medium text-blue-700">
                        ${user.recommendations} kali
                    </span>
                </td>

                <td class="px-5 py-4">
                    ${statusBadge(user.status)}
                </td>

                <td class="px-5 py-4">
                    <div class="flex items-center gap-2">
                        <button onclick="openDetailModal(${user.id})"
                            class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-medium text-slate-600 hover:bg-slate-100">
                            Detail
                        </button>

                        <button onclick="openStatusModal(${user.id})"
                            class="rounded-lg px-3 py-2 text-xs font-medium
                            ${user.status === 'active'
                                ? 'border border-red-200 text-red-600 hover:bg-red-50'
                                : 'border border-emerald-200 text-emerald-600 hover:bg-emerald-50'}">
                            ${user.status === 'active' ? 'Nonaktifkan' : 'Aktifkan'}
                        </button>
                    </div>
                </td>
            `;

            tbody.appendChild(tr);
        });

        document.getElementById('tableInfo').textContent =
            `Menampilkan ${filteredUsers.length} dari ${users.length} pengguna`;

        updateStatistics();
    }

    // ============================================
    // DETAIL MODAL
    // ============================================

    function openDetailModal(id) {
        const user = users.find(user => user.id === id);

        if (!user) return;

        document.getElementById('detailAvatar').textContent =
            user.name.charAt(0).toUpperCase();

        document.getElementById('detailName').textContent = user.name;
        document.getElementById('detailEmail').textContent = user.email;

        document.getElementById('detailStatus').innerHTML =
            statusBadge(user.status);

        document.getElementById('infoName').textContent = user.name;
        document.getElementById('infoEmail').textContent = user.email;
        document.getElementById('infoDate').textContent = formatDate(user.registration);
        document.getElementById('infoStatus').textContent =
            user.status === 'active' ? 'Aktif' : 'Nonaktif';

        document.getElementById('infoRecommendations').textContent =
            user.recommendations + ' kali';

        // RECOMMENDATION HISTORY

        const historyContainer =
            document.getElementById('detailRecommendationList');

        historyContainer.innerHTML = '';

        if (user.history.length === 0) {
            historyContainer.innerHTML = `
                <div class="rounded-lg bg-slate-50 p-4 text-sm text-slate-500">
                    Pengguna belum memiliki riwayat rekomendasi.
                </div>
            `;
        } else {
            user.history.forEach(item => {
                const historyCard = document.createElement('div');

                historyCard.className =
                    'rounded-lg border border-slate-200 p-4';

                const phonesHTML = item.phones.map(phone => `
                    <li class="text-sm text-slate-600">${phone}</li>
                `).join('');

                historyCard.innerHTML = `
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                        <p class="font-medium text-slate-800">${item.profile}</p>
                        <p class="text-xs text-slate-500">${formatDate(item.date)}</p>
                    </div>

                    <p class="mt-3 text-xs font-medium uppercase tracking-wider text-slate-400">
                        Rekomendasi
                    </p>

                    <ol class="mt-2 list-inside list-decimal space-y-1">
                        ${phonesHTML}
                    </ol>
                `;

                historyContainer.appendChild(historyCard);
            });
        }

        // FEEDBACK

        document.getElementById('detailFeedback').textContent =
            user.feedback || 'Belum memberikan feedback.';

        const modal = document.getElementById('detailModal');

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDetailModal() {
        const modal = document.getElementById('detailModal');

        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // ============================================
    // ACCOUNT STATUS MODAL
    // ============================================

    let selectedUserId = null;

    function openStatusModal(id) {
        const user = users.find(user => user.id === id);

        if (!user) return;

        selectedUserId = id;

        const modal = document.getElementById('statusModal');
        const title = document.getElementById('statusModalTitle');
        const message = document.getElementById('statusModalMessage');
        const button = document.getElementById('confirmStatusButton');

        if (user.status === 'active') {
            title.textContent = 'Nonaktifkan Akun?';

            message.textContent =
                `Apakah Anda yakin ingin menonaktifkan akun ${user.name}? ` +
                'Pengguna tidak akan dapat menggunakan akun selama status nonaktif.';

            button.textContent = 'Nonaktifkan';
            button.className =
                'rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700';
        } else {
            title.textContent = 'Aktifkan Akun?';

            message.textContent =
                `Apakah Anda yakin ingin mengaktifkan kembali akun ${user.name}?`;

            button.textContent = 'Aktifkan';
            button.className =
                'rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700';
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeStatusModal() {
        const modal = document.getElementById('statusModal');

        modal.classList.add('hidden');
        modal.classList.remove('flex');

        selectedUserId = null;
    }

    document.getElementById('confirmStatusButton').addEventListener('click', function() {
        if (selectedUserId === null) return;

        const user = users.find(user => user.id === selectedUserId);

        if (!user) return;

        user.status = user.status === 'active' ? 'inactive' : 'active';

        renderUsers();
        closeStatusModal();

        showToast(
            user.status === 'active'
                ? `Akun ${user.name} berhasil diaktifkan.`
                : `Akun ${user.name} berhasil dinonaktifkan.`
        );
    });

    // ============================================
    // TOAST NOTIFICATION
    // ============================================

    let toastTimeout;

    function showToast(message) {
        const toast = document.getElementById('toast');

        toast.textContent = message;
        toast.classList.remove('hidden');

        clearTimeout(toastTimeout);

        toastTimeout = setTimeout(() => {
            toast.classList.add('hidden');
        }, 3000);
    }

    // ============================================
    // FILTER EVENTS
    // ============================================

    document.getElementById('searchUser').addEventListener('input', renderUsers);

    document.getElementById('statusFilter').addEventListener('change', renderUsers);

    document.getElementById('startDate').addEventListener('change', renderUsers);

    document.getElementById('endDate').addEventListener('change', renderUsers);

    document.getElementById('resetFilters').addEventListener('click', function() {
        document.getElementById('searchUser').value = '';
        document.getElementById('statusFilter').value = 'all';
        document.getElementById('startDate').value = '';
        document.getElementById('endDate').value = '';

        renderUsers();
    });

    // ============================================
    // INITIALIZATION
    // ============================================

    renderUsers();
</script>
@endpush
