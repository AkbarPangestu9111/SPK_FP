@extends('layouts.app')

@section('title', 'Beranda - SPK Smartphone')

@section('content')

<section class="relative overflow-hidden bg-white">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 md:grid-cols-2 md:py-28">
        <div>
            <span class="mb-6 inline-flex rounded-full bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700">
                SMARTPHONE RECOMMENDATION SYSTEM
            </span>
            <h1 class="mb-6 text-4xl font-extrabold leading-tight tracking-tight text-slate-900 md:text-5xl">
                Temukan Smartphone <span class="text-blue-600">Terbaik untuk Kebutuhanmu</span>
            </h1>
            <p class="mb-8 max-w-xl text-lg leading-relaxed text-slate-600">
                Bingung memilih smartphone yang sesuai? Dapatkan rekomendasi berdasarkan kebutuhan, spesifikasi, dan anggaran melalui sistem pendukung keputusan dengan metode AHP dan SAW.
            </p>

            <div class="flex flex-wrap gap-4">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="rounded-xl bg-blue-600 px-7 py-3.5 font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                            Ke Dashboard Admin <span class="ml-2">→</span>
                        </a>
                    @else
                        <a href="{{ route('rekomendasi.index') }}" class="rounded-xl bg-blue-600 px-7 py-3.5 font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                            Mulai Rekomendasi <span class="ml-2">→</span>
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="rounded-xl bg-blue-600 px-7 py-3.5 font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                        Mulai Rekomendasi <span class="ml-2">→</span>
                    </a>
                @endauth

                <a href="#cara-kerja" class="rounded-xl border border-slate-300 px-7 py-3.5 font-semibold text-slate-700 transition hover:bg-slate-50">
                    Pelajari Sistem
                </a>
            </div>
        </div>

        <!-- Ilustrasi Hero -->
        <div class="relative flex items-center justify-center rounded-3xl bg-blue-50 p-8 md:p-12">
            <div class="relative w-full max-w-sm rounded-3xl border border-slate-100 bg-white p-6 shadow-2xl">
                <div class="mb-6 flex items-center justify-between">
                    <p class="text-sm font-semibold text-slate-900">Rekomendasi Terbaik</p>
                    <span class="rounded-lg bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">TOP 5</span>
                </div>
                <div class="mb-5 flex items-center gap-4 rounded-2xl bg-slate-50 p-4">
                    <div class="flex h-20 w-16 items-center justify-center rounded-xl bg-blue-100 text-3xl">📱</div>
                    <div>
                        <p class="font-bold text-slate-900">Smartphone</p>
                        <p class="mt-1 text-xs text-slate-500">Rekomendasi Gaming</p>
                        <p class="mt-2 text-sm font-bold text-blue-600">Skor SAW: 0.95</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection