@extends('layouts.app')

@section('title', 'Pengantar & Sejarah - Presentasi')
@section('header_title', '1. Pengantar & Sejarah')

@section('content')
<div class="max-w-4xl mx-auto mt-4">
    <div class="bg-white/80 dark:bg-slate-900/60 backdrop-blur-xl border border-purple-200/50 dark:border-purple-800/50 rounded-3xl p-8 md:p-12 shadow-2xl relative overflow-hidden animate-[slideUp_0.5s_ease-out]">
        <!-- Decorative blob -->
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-purple-500/20 rounded-full blur-3xl pointer-events-none"></div>
        
        <h2 class="text-3xl md:text-5xl font-bold mb-6 text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-indigo-600 dark:from-purple-400 dark:to-indigo-400">
            Kriptografi Klasik: Playfair Cipher
        </h2>
        
        <div class="space-y-6 text-lg text-slate-700 dark:text-slate-300 leading-relaxed">
            <p>
                Ditemukan oleh <strong class="text-slate-900 dark:text-white">Charles Wheatstone</strong> pada tahun 1854, namun dipopulerkan oleh sahabatnya, <strong class="text-slate-900 dark:text-white">Lord Playfair</strong>, sehingga namanya lebih dikenal sebagai Playfair Cipher.
            </p>
            
            <div class="bg-purple-50 dark:bg-purple-900/20 border-l-4 border-purple-500 p-6 rounded-r-xl my-8">
                <h3 class="font-semibold text-purple-800 dark:text-purple-300 mb-2">Konteks Sejarah</h3>
                <p class="text-base text-purple-700 dark:text-purple-400">Ini adalah cipher substitusi digraf (dua huruf) pertama yang praktis. Digunakan secara luas oleh pasukan Inggris pada Perang Boer Kedua dan Perang Dunia I karena sangat cepat dienkripsi secara manual di medan perang tanpa perangkat khusus.</p>
            </div>

            <p>
                <span class="block font-semibold text-xl mb-2 text-slate-800 dark:text-white">Keunggulan pada Masanya:</span>
                Jauh lebih aman dibanding cipher substitusi sederhana karena mengenkripsi <em>pasangan huruf</em> (digraf), bukan huruf tunggal. Ini membuat teknik pemecahan sandi tradisional (Analisis Frekuensi Huruf Tunggal) menjadi jauh lebih sulit dan butuh waktu lama untuk dipecahkan.
            </p>
        </div>

        <div class="mt-12 flex justify-end">
            <a href="{{ route('presentasi.konsep') }}" class="group bg-slate-900 dark:bg-white text-white dark:text-slate-900 px-6 py-3 rounded-xl font-medium flex items-center gap-2 hover:scale-105 transition-transform shadow-lg shadow-slate-900/20 dark:shadow-white/20">
                Selanjutnya: Konsep & Aturan
                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>
    </div>
</div>
@endsection
