@extends('layouts.app')

@section('title', 'Dashboard Utama - UTS Playfair')
@section('header_title', 'Dashboard Utama')

@section('content')
<div class="max-w-6xl mx-auto mt-8 px-4">
    <!-- Hero Section -->
    <div class="relative overflow-hidden bg-gradient-to-br from-emerald-600 to-teal-700 rounded-[2.5rem] p-12 mb-12 shadow-2xl shadow-emerald-500/20 animate-[slideUp_0.6s_ease-out]">
        <!-- Decorative circles -->
        <div class="absolute top-[-20%] right-[-10%] w-96 h-96 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute bottom-[-20%] left-[-10%] w-64 h-64 rounded-full bg-black/10 blur-2xl"></div>

        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-12">
            <div class="text-center md:text-left space-y-4 max-w-2xl">
                <div class="inline-flex items-center px-4 py-1.5 rounded-full bg-emerald-400/20 border border-emerald-400/30 text-emerald-100 text-sm font-bold tracking-widest uppercase mb-4 animate-bounce">
                    Proyek UTS - Keamanan Informasi
                </div>
                <h1 class="text-5xl md:text-7xl font-black text-white leading-tight tracking-tight">
                    Playfair Cipher <br> <span class="text-emerald-300">Simulator & Materi</span>
                </h1>
                <p class="text-emerald-50/80 text-xl font-medium leading-relaxed">
                    Sistem edukasi interaktif untuk memahami algoritma kriptografi klasik Playfair, mulai dari sejarah, logika modulo, hingga simulasi perhitungan.
                </p>
                <div class="pt-6 flex flex-wrap justify-center md:justify-start gap-4">
                    <a href="{{ route('presentasi.sejarah') }}" class="px-8 py-4 bg-white text-emerald-700 font-bold rounded-2xl shadow-xl hover:scale-105 transition-all hover:shadow-white/20">
                        Mulai Presentasi
                    </a>
                    <a href="{{ route('simulator') }}" class="px-8 py-4 bg-emerald-500/20 border-2 border-emerald-400/50 text-white font-bold rounded-2xl hover:bg-emerald-500/30 transition-all">
                        Coba Simulator
                    </a>
                </div>
            </div>
            
            <div class="hidden lg:block relative group">
                <div class="absolute inset-0 bg-emerald-400/20 blur-3xl group-hover:bg-emerald-400/30 transition-all"></div>
                <div class="relative w-80 h-80 bg-white/10 backdrop-blur-md rounded-3xl border border-white/20 flex items-center justify-center p-8 transform rotate-3 group-hover:rotate-0 transition-transform duration-500 shadow-2xl">
                     <div class="grid grid-cols-5 gap-2 w-full h-full opacity-60">
                        @for($i=0; $i<25; $i++)
                            <div class="border border-white/30 rounded flex items-center justify-center text-white font-bold text-xs">?</div>
                        @endfor
                     </div>
                     <div class="absolute inset-0 flex items-center justify-center text-6xl font-black text-white drop-shadow-lg">
                        5x5
                     </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Members Section -->
    <div class="space-y-8 mb-16">
        <div class="text-center space-y-2">
            <h2 class="text-3xl font-extrabold text-slate-800 dark:text-white tracking-tight">Anggota Kelompok</h2>
            <p class="text-slate-500 dark:text-slate-400 font-medium">Mahasiswa Sistem Informasi - Angkatan 2023</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @php
                $members = [
                    ['name' => 'Marselinus Dewadaru', 'nim' => '2313012', 'color' => 'from-blue-500 to-indigo-600', 'icon' => 'M'],
                    ['name' => 'I Komang Darmawan', 'nim' => '2313010', 'color' => 'from-emerald-500 to-teal-600', 'icon' => 'I'],
                    ['name' => 'Alifah Khoirunnisa', 'nim' => '2313011', 'color' => 'from-rose-500 to-pink-600', 'icon' => 'A'],
                ];
            @endphp

            @foreach($members as $member)
            <div class="group relative bg-white dark:bg-slate-900 rounded-3xl p-8 border border-slate-200 dark:border-slate-800 shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br {{ $member['color'] }} opacity-[0.03] rounded-bl-full group-hover:opacity-10 transition-opacity"></div>
                
                <div class="relative z-10 flex flex-col items-center text-center">
                    <div class="w-20 h-20 bg-gradient-to-br {{ $member['color'] }} rounded-2xl flex items-center justify-center text-white text-3xl font-black shadow-lg mb-6 transform group-hover:scale-110 group-hover:rotate-6 transition-all">
                        {{ $member['icon'] }}
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 dark:text-white mb-2">{{ $member['name'] }}</h3>
                    <div class="px-4 py-1.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 font-mono text-sm font-bold border border-slate-200 dark:border-slate-700">
                        NIM: {{ $member['nim'] }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Features Overview -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
        <div class="bg-blue-500 rounded-3xl p-8 text-white relative overflow-hidden group">
            <div class="absolute bottom-[-10%] right-[-10%] opacity-20 group-hover:scale-110 transition-transform">
                <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
            </div>
            <h4 class="text-2xl font-black mb-4">Interaktif & Visual</h4>
            <p class="text-blue-100 text-lg leading-relaxed mb-6">
                Belajar langkah-demi-langkah dengan visualisasi matriks yang menyorot setiap proses enkripsi dan dekripsi secara otomatis.
            </p>
            <a href="{{ route('presentasi.konsep') }}" class="inline-flex items-center gap-2 font-bold hover:gap-4 transition-all">
                Pelajari Konsep <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>
        
        <div class="bg-indigo-600 rounded-3xl p-8 text-white relative overflow-hidden group">
            <div class="absolute bottom-[-10%] right-[-10%] opacity-20 group-hover:scale-110 transition-transform">
                <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 24 24"><path d="M4 14l4 4L18 6l-2-2L8 14l-2-2-2 2z"/></svg>
            </div>
            <h4 class="text-2xl font-black mb-4">Logic Modulo 5</h4>
            <p class="text-indigo-100 text-lg leading-relaxed mb-6">
                Eksplorasi mendalam tentang operasi sisa bagi (modulo) yang merupakan inti dari pergerakan huruf dalam matriks Playfair.
            </p>
            <a href="{{ route('presentasi.modulo') }}" class="inline-flex items-center gap-2 font-bold hover:gap-4 transition-all">
                Lihat Logika <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>
    </div>
</div>
@endsection
