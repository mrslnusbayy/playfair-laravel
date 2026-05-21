@extends('layouts.app')

@section('title', 'Konsep & Aturan - Presentasi')
@section('header_title', '2. Konsep & Aturan')

@section('content')
<div class="max-w-5xl mx-auto mt-4">
    <div class="bg-white/80 dark:bg-slate-900/60 backdrop-blur-xl border border-blue-200/50 dark:border-blue-800/50 rounded-3xl p-8 md:p-10 shadow-2xl relative animate-[slideUp_0.5s_ease-out]">
        
        <h2 class="text-3xl md:text-4xl font-bold mb-8 text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-cyan-600 dark:from-blue-400 dark:to-cyan-400">
            Aturan Main Playfair Cipher
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-6">
                <div class="bg-blue-50 dark:bg-blue-900/20 p-5 rounded-2xl border border-blue-100 dark:border-blue-800/50">
                    <h3 class="font-bold text-lg text-blue-800 dark:text-blue-300 mb-2 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        Matriks Kunci 5x5
                    </h3>
                    <p class="text-sm text-slate-700 dark:text-slate-300">Menggunakan grid 5x5 berisi abjad. Huruf <strong class="text-slate-900 dark:text-white">J</strong> dihilangkan (disamakan dengan I) agar pas 25 kotak. Kata kunci dimasukkan terlebih dahulu tanpa huruf ganda, lalu sisa kotak diisi abjad yang belum terpakai.</p>
                </div>
                
                <div class="bg-slate-50 dark:bg-slate-800/50 p-5 rounded-2xl border border-slate-200 dark:border-slate-700/50">
                    <h3 class="font-bold text-lg text-slate-800 dark:text-slate-200 mb-3">Persiapan Pesan (Pre-processing)</h3>
                    <ul class="list-disc list-inside text-sm text-slate-600 dark:text-slate-400 space-y-2">
                        <li>Hapus semua spasi & karakter non-alfabet.</li>
                        <li>Bagi pesan menjadi pasangan 2 huruf (digraf).</li>
                        <li>Jika ada huruf ganda dalam satu pasangan (contoh: LL), sisipkan <strong>'X'</strong> di tengahnya (L-X-L).</li>
                        <li>Jika huruf ganjil, tambahkan <strong>'X'</strong> di akhir.</li>
                    </ul>
                </div>
            </div>

            <div class="space-y-4">
                <h3 class="font-bold text-xl text-slate-800 dark:text-white mb-4">3 Aturan Pergeseran Utama</h3>
                
                <div class="flex gap-4 items-start p-4 bg-white dark:bg-slate-950 rounded-xl shadow-sm border border-slate-100 dark:border-slate-800">
                    <div class="bg-rose-100 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 w-8 h-8 rounded-lg flex items-center justify-center font-bold shrink-0">1</div>
                    <div>
                        <h4 class="font-semibold text-slate-800 dark:text-slate-200">Baris yang Sama</h4>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Geser masing-masing huruf <strong class="text-slate-700 dark:text-slate-300">1 langkah ke KANAN</strong> (atau Kiri untuk dekripsi).</p>
                    </div>
                </div>

                <div class="flex gap-4 items-start p-4 bg-white dark:bg-slate-950 rounded-xl shadow-sm border border-slate-100 dark:border-slate-800">
                    <div class="bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 w-8 h-8 rounded-lg flex items-center justify-center font-bold shrink-0">2</div>
                    <div>
                        <h4 class="font-semibold text-slate-800 dark:text-slate-200">Kolom yang Sama</h4>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Geser masing-masing huruf <strong class="text-slate-700 dark:text-slate-300">1 langkah ke BAWAH</strong> (atau Atas untuk dekripsi).</p>
                    </div>
                </div>

                <div class="flex gap-4 items-start p-4 bg-white dark:bg-slate-950 rounded-xl shadow-sm border border-slate-100 dark:border-slate-800">
                    <div class="bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 w-8 h-8 rounded-lg flex items-center justify-center font-bold shrink-0">3</div>
                    <div>
                        <h4 class="font-semibold text-slate-800 dark:text-slate-200">Membentuk Persegi</h4>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Ganti dengan karakter pada baris yang sama, namun <strong class="text-slate-700 dark:text-slate-300">tukar posisi kolomnya</strong> ke sudut yang berlawanan.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-10 flex justify-between items-center">
            <a href="{{ route('presentasi.sejarah') }}" class="text-slate-500 hover:text-slate-800 dark:hover:text-white px-4 py-2 font-medium flex items-center gap-2 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali
            </a>
            <a href="{{ route('presentasi.modulo') }}" class="group bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-medium flex items-center gap-2 transition-colors shadow-lg shadow-blue-600/30">
                Lanjut: Logika Modulo
                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>
    </div>
</div>
@endsection
