@extends('layouts.app')

@section('title', 'Logika Modulo 5 - Presentasi')
@section('header_title', '3. Logika Modulo 5')

@section('content')
<div class="max-w-6xl mx-auto mt-4">
    <div class="bg-white/80 dark:bg-slate-900/60 backdrop-blur-xl border border-emerald-200/50 dark:border-emerald-800/50 rounded-3xl p-8 md:p-10 shadow-2xl animate-[slideUp_0.5s_ease-out]">
        
        <div class="text-center max-w-3xl mx-auto mb-10">
            <h2 class="text-3xl md:text-5xl font-bold mb-4 text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-600 dark:from-emerald-400 dark:to-teal-400">
                Matematika di Balik Playfair
            </h2>
            <p class="text-lg text-slate-600 dark:text-slate-400">
                Bagaimana matriks 5x5 menangani pergeseran huruf agar tidak "keluar batas"? Rahasianya ada pada operasi <strong class="text-slate-800 dark:text-white">Modulo 5</strong>.
            </p>
        </div>

        <div class="bg-slate-900 rounded-2xl p-6 mb-10 text-center font-mono text-xl md:text-2xl text-emerald-400 shadow-inner border border-slate-800">
            ( Posisi Saat Ini + Pergeseran ) <span class="text-white">mod 5</span> = Posisi Baru
        </div>

        <div class="flex justify-center items-center">
            <!-- Interaktif Visual Modulo -->
            <div class="flex flex-col items-center justify-center p-8 w-full max-w-2xl bg-slate-50 dark:bg-slate-800/50 rounded-2xl border border-slate-200 dark:border-slate-700">
                <div class="relative w-64 h-64 md:w-80 md:h-80" id="modulo-wheel">
                    <svg viewBox="0 0 200 200" class="w-full h-full drop-shadow-xl">
                        <circle cx="100" cy="100" r="80" fill="none" stroke="currentColor" stroke-width="20" class="text-slate-200 dark:text-slate-700"/>
                        
                        <path id="seg-0" d="M100 20 A80 80 0 0 1 176 75" fill="none" stroke="currentColor" stroke-width="20" class="text-emerald-500/80 hover:stroke-emerald-400 transition-colors cursor-pointer" onclick="setActive(0)"/>
                        <text x="135" y="45" font-size="20" font-weight="bold" fill="currentColor" class="text-slate-800 dark:text-white font-mono pointer-events-none">0</text>
                        
                        <path id="seg-1" d="M176 75 A80 80 0 0 1 147 164" fill="none" stroke="currentColor" stroke-width="20" class="text-emerald-500/60 hover:stroke-emerald-400 transition-colors cursor-pointer" onclick="setActive(1)"/>
                        <text x="175" y="125" font-size="20" font-weight="bold" fill="currentColor" class="text-slate-800 dark:text-white font-mono pointer-events-none">1</text>
                        
                        <path id="seg-2" d="M147 164 A80 80 0 0 1 52 164" fill="none" stroke="currentColor" stroke-width="20" class="text-emerald-500/40 hover:stroke-emerald-400 transition-colors cursor-pointer" onclick="setActive(2)"/>
                        <text x="95" y="185" font-size="20" font-weight="bold" fill="currentColor" class="text-slate-800 dark:text-white font-mono pointer-events-none">2</text>
                        
                        <path id="seg-3" d="M52 164 A80 80 0 0 1 23 75" fill="none" stroke="currentColor" stroke-width="20" class="text-emerald-500/20 hover:stroke-emerald-400 transition-colors cursor-pointer" onclick="setActive(3)"/>
                        <text x="15" y="125" font-size="20" font-weight="bold" fill="currentColor" class="text-slate-800 dark:text-white font-mono pointer-events-none">3</text>
                        
                        <path id="seg-4" d="M23 75 A80 80 0 0 1 100 20" fill="none" stroke="currentColor" stroke-width="20" class="text-emerald-500/10 hover:stroke-emerald-400 transition-colors cursor-pointer" onclick="setActive(4)"/>
                        <text x="50" y="45" font-size="20" font-weight="bold" fill="currentColor" class="text-slate-800 dark:text-white font-mono pointer-events-none">4</text>
                    </svg>
                    
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <div class="text-center bg-white dark:bg-slate-900 rounded-full w-24 h-24 md:w-32 md:h-32 flex flex-col items-center justify-center shadow-lg border-4 border-emerald-500 transition-all duration-300 transform scale-100" id="center-circle">
                            <span class="text-xs text-slate-500 uppercase tracking-widest">Indeks</span>
                            <span id="active-index" class="text-3xl md:text-5xl font-bold font-mono text-slate-800 dark:text-white transition-opacity">0</span>
                        </div>
                    </div>
                </div>
                <p class="mt-8 text-base text-slate-600 dark:text-slate-400 text-center max-w-sm">Matriks berputar tanpa akhir. Operasi modulo memastikan indeks array tidak akan pernah keluar batas (Out of Bounds).</p>
            </div>
        </div>

        <div class="mt-10 flex justify-between items-center">
            <a href="{{ route('presentasi.konsep') }}" class="text-slate-500 hover:text-slate-800 dark:hover:text-white px-4 py-2 font-medium flex items-center gap-2 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali
            </a>
            <a href="{{ route('presentasi.modulo_enkripsi') }}" class="group bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white px-6 py-3 rounded-xl font-medium flex items-center gap-2 transition-all shadow-lg shadow-emerald-500/30 hover:scale-105">
                Lanjut: Modulo pada Enkripsi
                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function setActive(index) {
        document.getElementById('active-index').innerText = index;
        
        // Reset all segments
        for(let i=0; i<5; i++) {
            document.getElementById('seg-'+i).classList.remove('stroke-emerald-400');
            document.getElementById('seg-'+i).classList.add('text-emerald-500/20');
        }
        
        // Highlight active
        document.getElementById('seg-'+index).classList.remove('text-emerald-500/20');
        document.getElementById('seg-'+index).classList.add('stroke-emerald-400');
        
        // Animate center
        const center = document.getElementById('center-circle');
        center.classList.add('scale-110');
        setTimeout(() => center.classList.remove('scale-110'), 200);
    }
    
    // Auto cycle setup
    let currentIndex = 0;
    let autoPlay = setInterval(() => {
        currentIndex = (currentIndex + 1) % 5;
        setActive(currentIndex);
    }, 2000);

    // Stop auto cycle if user clicks
    document.getElementById('modulo-wheel').addEventListener('click', () => {
        clearInterval(autoPlay);
    });
</script>
@endpush
