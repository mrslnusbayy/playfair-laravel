@extends('layouts.app')

@section('title', 'Implementasi Dekripsi - Presentasi')
@section('header_title', '5. Modulo pada Dekripsi')

@section('content')
<div class="max-w-6xl mx-auto mt-4">
    <div class="bg-white/80 dark:bg-slate-900/60 backdrop-blur-xl border border-rose-200/50 dark:border-rose-800/50 rounded-3xl p-8 md:p-10 shadow-2xl animate-[slideUp_0.5s_ease-out]">
        
        <h2 class="text-3xl md:text-4xl font-bold mb-6 text-transparent bg-clip-text bg-gradient-to-r from-rose-500 to-pink-600 dark:from-rose-400 dark:to-pink-400">
            Dinamis: Modulo pada Dekripsi
        </h2>
        
        <div class="bg-rose-50 dark:bg-rose-900/10 border-l-4 border-rose-500 p-6 rounded-r-2xl mb-8">
            <p class="text-lg text-rose-800 dark:text-rose-300">
                Saat <strong>Dekripsi</strong>, karena indeks array tidak bisa bernilai negatif saat digeser ke Kiri/Atas (mundur 1), kita menggunakan trik <strong>Maju 4 Langkah (+4)</strong>. Mari buktikan lewat tabel hitungan di bawah ini!
            </p>
        </div>

        <form method="POST" action="{{ route('presentasi.modulo_dekripsi') }}" class="mb-10 bg-slate-50 dark:bg-slate-800/50 p-6 rounded-2xl border border-slate-200 dark:border-slate-700">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Kunci (Key)</label>
                    <input type="text" name="key" value="{{ $inputKey ?? 'KUNCI' }}" class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/50 uppercase transition-all shadow-sm">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Pesan Sandi (Ciphertext)</label>
                    <input type="text" name="message" value="{{ $inputMessage ?? 'QIVBMV' }}" class="w-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-600 rounded-xl px-4 py-3 focus:outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/50 uppercase transition-all shadow-sm">
                </div>
            </div>
            <div class="mt-6 flex justify-end">
                <button type="submit" class="bg-rose-500 hover:bg-rose-600 text-white font-bold px-8 py-3 rounded-xl transition-colors shadow-md hover:shadow-lg flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path></svg>
                    Proses Dekripsi
                </button>
            </div>
        </form>

        @if(isset($matrix) && isset($steps))
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-10">
            <!-- Render Matrix -->
            <div class="lg:col-span-4 flex flex-col items-center">
                <h3 class="font-bold text-slate-800 dark:text-white mb-4 text-center">Matriks Koordinat 5x5</h3>
                <div class="inline-block border border-slate-200 dark:border-slate-700 rounded-xl overflow-hidden bg-white dark:bg-slate-800 shadow-sm relative">
                    <div class="flex bg-slate-100 dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700">
                        <div class="w-8 h-8 md:w-12 md:h-12 flex items-center justify-center font-mono text-xs text-slate-400">#</div>
                        @for($c=0; $c<5; $c++)
                            <div class="w-8 h-8 md:w-12 md:h-12 flex items-center justify-center font-mono text-xs font-bold text-rose-600 dark:text-rose-400 border-l border-slate-200 dark:border-slate-700 bg-rose-50 dark:bg-rose-900/10">{{ $c }}</div>
                        @endfor
                    </div>
                    @foreach($matrix as $r => $row)
                        <div class="flex border-b last:border-b-0 border-slate-200 dark:border-slate-700">
                            <div class="w-8 h-8 md:w-12 md:h-12 flex items-center justify-center font-mono text-xs font-bold text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-900/10 border-r border-slate-200 dark:border-slate-700">{{ $r }}</div>
                            @foreach($row as $c => $char)
                                <div id="cell-{{ $r }}-{{ $c }}" class="cell-base w-8 h-8 md:w-12 md:h-12 flex items-center justify-center font-bold text-sm md:text-lg border-r last:border-r-0 border-slate-200 dark:border-slate-700 hover:bg-rose-100 dark:hover:bg-rose-900/30 transition-colors cursor-crosshair group relative">
                                    {{ $char }}
                                    <div class="absolute inset-0 border-2 border-transparent group-hover:border-rose-400 z-10 pointer-events-none"></div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 text-sm text-slate-500 font-mono text-center">Format: [Baris, Kolom]</div>
            </div>

            <!-- Tabel Langkah -->
            <div class="lg:col-span-8">
                <h3 class="font-bold text-slate-800 dark:text-white mb-4">Rincian Hitungan Dekripsi (+4 Modulo)</h3>
                <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700 shadow-sm">
                    <table class="w-full text-sm text-left text-slate-600 dark:text-slate-400">
                        <thead class="bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300">
                            <tr>
                                <th class="px-4 py-3 border-b border-slate-200 dark:border-slate-700">Pasangan</th>
                                <th class="px-4 py-3 border-b border-slate-200 dark:border-slate-700">Posisi Awal [B,K]</th>
                                <th class="px-4 py-3 border-b border-slate-200 dark:border-slate-700">Aturan (+4)</th>
                                <th class="px-4 py-3 border-b border-slate-200 dark:border-slate-700 min-w-[180px]">Proses Modulo</th>
                                <th class="px-4 py-3 border-b border-slate-200 dark:border-slate-700">Posisi Akhir [B,K]</th>
                                <th class="px-4 py-3 border-b border-slate-200 dark:border-slate-700">Hasil</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($steps as $index => $step)
                            @php
                                $ruleLabel = $step['rule'] == 'row' ? 'Baris Sama' : ($step['rule'] == 'col' ? 'Kolom Sama' : 'Persegi');
                                $ruleColor = $step['rule'] == 'row' ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400' : 
                                            ($step['rule'] == 'col' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' : 
                                            'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400');
                                
                                // Hitungan Modulo for A (Dekripsi = +4)
                                $mathA = '<span class="text-slate-400 italic">Tidak ada (Tukar Sudut)</span>';
                                if($step['rule'] == 'row') {
                                    $mathA = 'Kolom: ('.$step['pos_a'][1].'+4) mod 5 = <b class="text-rose-600 dark:text-rose-400">'.$step['pos_out_a'][1].'</b>';
                                } elseif($step['rule'] == 'col') {
                                    $mathA = 'Baris: ('.$step['pos_a'][0].'+4) mod 5 = <b class="text-rose-600 dark:text-rose-400">'.$step['pos_out_a'][0].'</b>';
                                }
                                
                                // Hitungan Modulo for B
                                $mathB = '-';
                                if($step['rule'] == 'row') {
                                    $mathB = 'Kolom: ('.$step['pos_b'][1].'+4) mod 5 = <b class="text-rose-600 dark:text-rose-400">'.$step['pos_out_b'][1].'</b>';
                                } elseif($step['rule'] == 'col') {
                                    $mathB = 'Baris: ('.$step['pos_b'][0].'+4) mod 5 = <b class="text-rose-600 dark:text-rose-400">'.$step['pos_out_b'][0].'</b>';
                                }
                            @endphp
                            <tr class="border-b last:border-b-0 border-slate-100 dark:border-slate-800 hover:bg-rose-50 dark:hover:bg-rose-900/20 transition-colors group cursor-pointer" onclick="highlightStep({{ $index }})">
                                <td class="px-4 py-3 font-bold text-rose-600 dark:text-rose-400 text-base">{{ $step['pair_in'] }}</td>
                                <td class="px-4 py-3 font-mono text-xs leading-relaxed">
                                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ $step['pair_in'][0] }}</span>: [{{ $step['pos_a'][0] }}, {{ $step['pos_a'][1] }}]<br>
                                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ $step['pair_in'][1] }}</span>: [{{ $step['pos_b'][0] }}, {{ $step['pos_b'][1] }}]
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded text-[11px] font-bold uppercase tracking-wider {{ $ruleColor }}">{{ $ruleLabel }}</span>
                                </td>
                                <td class="px-4 py-3 font-mono text-xs leading-relaxed bg-rose-50/50 dark:bg-rose-900/5">
                                    <div><span class="font-bold">{{ $step['pair_in'][0] }}</span> &rarr; {!! $mathA !!}</div>
                                    @if($step['rule'] != 'rect')
                                    <div class="mt-1"><span class="font-bold">{{ $step['pair_in'][1] }}</span> &rarr; {!! $mathB !!}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-mono text-xs leading-relaxed">
                                    <span class="font-bold text-emerald-600 dark:text-emerald-400">{{ $step['pair_out'][0] }}</span>: [{{ $step['pos_out_a'][0] }}, {{ $step['pos_out_a'][1] }}]<br>
                                    <span class="font-bold text-emerald-600 dark:text-emerald-400">{{ $step['pair_out'][1] }}</span>: [{{ $step['pos_out_b'][0] }}, {{ $step['pos_out_b'][1] }}]
                                </td>
                                <td class="px-4 py-3 font-bold text-emerald-600 dark:text-emerald-400 text-base group-hover:scale-110 transition-transform origin-left">{{ $step['pair_out'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4 bg-slate-900 rounded-xl p-4 flex items-center justify-between border border-slate-800 shadow-inner">
                    <span class="text-slate-400 text-sm">Hasil Akhir (Plaintext Asli):</span>
                    <span class="font-mono text-xl text-emerald-400 font-bold tracking-widest">{{ $resultMessage }}</span>
                </div>
            </div>
        </div>

        <!-- Penjabaran Detail Per-Digraf -->
        <div class="mb-10 animate-[slideUp_0.8s_ease-out]">
            <h3 class="font-bold text-2xl text-slate-800 dark:text-white mb-6 flex items-center gap-2">
                <svg class="w-6 h-6 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                Penjabaran Detail Per-Digraf
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach($steps as $index => $step)
                <div class="bg-slate-50 dark:bg-slate-800/50 p-6 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-md transition-all relative overflow-hidden group">
                    <div class="absolute top-0 left-0 w-full h-1 bg-rose-500"></div>
                    
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="font-bold text-lg text-slate-800 dark:text-white">Langkah {{ $index + 1 }}</h4>
                        <div class="bg-rose-100 dark:bg-rose-900/30 text-rose-700 dark:text-rose-400 px-3 py-1 rounded-full text-sm font-bold font-mono tracking-widest shadow-sm">
                            {{ $step['pair_in'] }} &rarr; {{ $step['pair_out'] }}
                        </div>
                    </div>
                    
                    @php
                        $ruleName = $step['rule'] == 'row' ? 'Baris yang Sama' : ($step['rule'] == 'col' ? 'Kolom yang Sama' : 'Membentuk Persegi');
                    @endphp
                    
                    <p class="text-sm text-slate-600 dark:text-slate-400 mb-4 leading-relaxed">
                        Karakter <strong class="text-slate-800 dark:text-slate-200">{{ $step['pair_in'][0] }}</strong> <span class="font-mono text-xs">[{{ $step['pos_a'][0] }},{{ $step['pos_a'][1] }}]</span> dan 
                        <strong class="text-slate-800 dark:text-slate-200">{{ $step['pair_in'][1] }}</strong> <span class="font-mono text-xs">[{{ $step['pos_b'][0] }},{{ $step['pos_b'][1] }}]</span> 
                        berada pada aturan <strong class="text-rose-600 dark:text-rose-400">{{ $ruleName }}</strong>.
                    </p>

                    <div class="space-y-3">
                        @if($step['rule'] == 'row')
                            <div class="bg-white dark:bg-slate-900 p-4 rounded-xl border border-slate-200 dark:border-slate-700 text-sm shadow-sm">
                                <div class="mb-1">1. <span class="font-bold text-rose-600">{{ $step['pair_in'][0] }}</span> geser mundur 1 kolom (+4):</div>
                                <code class="bg-rose-50 dark:bg-black px-2 py-1.5 rounded block mb-2 font-bold text-rose-700 dark:text-rose-400 border border-rose-100 dark:border-rose-900/30">Kolom ({{ $step['pos_a'][1] }} + 4) mod 5 = {{ $step['pos_out_a'][1] }}</code>
                                <div>Menjadi <strong class="text-emerald-600 dark:text-emerald-400">{{ $step['pair_out'][0] }}</strong> di posisi <span class="font-mono text-xs">[{{ $step['pos_out_a'][0] }},{{ $step['pos_out_a'][1] }}]</span></div>
                            </div>
                            <div class="bg-white dark:bg-slate-900 p-4 rounded-xl border border-slate-200 dark:border-slate-700 text-sm shadow-sm">
                                <div class="mb-1">2. <span class="font-bold text-rose-600">{{ $step['pair_in'][1] }}</span> geser mundur 1 kolom (+4):</div>
                                <code class="bg-rose-50 dark:bg-black px-2 py-1.5 rounded block mb-2 font-bold text-rose-700 dark:text-rose-400 border border-rose-100 dark:border-rose-900/30">Kolom ({{ $step['pos_b'][1] }} + 4) mod 5 = {{ $step['pos_out_b'][1] }}</code>
                                <div>Menjadi <strong class="text-emerald-600 dark:text-emerald-400">{{ $step['pair_out'][1] }}</strong> di posisi <span class="font-mono text-xs">[{{ $step['pos_out_b'][0] }},{{ $step['pos_out_b'][1] }}]</span></div>
                            </div>
                        @elseif($step['rule'] == 'col')
                            <div class="bg-white dark:bg-slate-900 p-4 rounded-xl border border-slate-200 dark:border-slate-700 text-sm shadow-sm">
                                <div class="mb-1">1. <span class="font-bold text-rose-600">{{ $step['pair_in'][0] }}</span> geser mundur 1 baris (+4):</div>
                                <code class="bg-rose-50 dark:bg-black px-2 py-1.5 rounded block mb-2 font-bold text-rose-700 dark:text-rose-400 border border-rose-100 dark:border-rose-900/30">Baris ({{ $step['pos_a'][0] }} + 4) mod 5 = {{ $step['pos_out_a'][0] }}</code>
                                <div>Menjadi <strong class="text-emerald-600 dark:text-emerald-400">{{ $step['pair_out'][0] }}</strong> di posisi <span class="font-mono text-xs">[{{ $step['pos_out_a'][0] }},{{ $step['pos_out_a'][1] }}]</span></div>
                            </div>
                            <div class="bg-white dark:bg-slate-900 p-4 rounded-xl border border-slate-200 dark:border-slate-700 text-sm shadow-sm">
                                <div class="mb-1">2. <span class="font-bold text-rose-600">{{ $step['pair_in'][1] }}</span> geser mundur 1 baris (+4):</div>
                                <code class="bg-rose-50 dark:bg-black px-2 py-1.5 rounded block mb-2 font-bold text-rose-700 dark:text-rose-400 border border-rose-100 dark:border-rose-900/30">Baris ({{ $step['pos_b'][0] }} + 4) mod 5 = {{ $step['pos_out_b'][0] }}</code>
                                <div>Menjadi <strong class="text-emerald-600 dark:text-emerald-400">{{ $step['pair_out'][1] }}</strong> di posisi <span class="font-mono text-xs">[{{ $step['pos_out_b'][0] }},{{ $step['pos_out_b'][1] }}]</span></div>
                            </div>
                        @else
                            <div class="bg-slate-100 dark:bg-slate-900/50 p-5 rounded-xl border border-slate-200 dark:border-slate-700 text-sm h-full flex flex-col justify-center items-center text-center">
                                <div class="bg-slate-200 dark:bg-slate-800 p-3 rounded-full mb-3">
                                    <svg class="w-6 h-6 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                                </div>
                                <span class="font-bold text-slate-700 dark:text-slate-300 mb-2 block">Tanpa Operasi Modulo</span>
                                <p class="text-slate-500 dark:text-slate-400 text-xs leading-relaxed mb-3">
                                    Penyilangan sudut persegi tidak menambah atau mengurangi indeks baris/kolom sehingga tidak membutuhkan Modulo.
                                </p>
                                <div class="font-bold text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-900/20 px-4 py-2 rounded-lg border border-emerald-100 dark:border-emerald-800">
                                    Hasil: {{ $step['pair_out'] }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <div class="mt-10 flex justify-between items-center pt-6 border-t border-slate-200 dark:border-slate-800">
            <a href="{{ route('presentasi.modulo_enkripsi') }}" class="text-slate-500 hover:text-slate-800 dark:hover:text-white px-4 py-2 font-medium flex items-center gap-2 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali
            </a>
            <a href="{{ route('simulator') }}" class="group bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white px-6 py-3 rounded-xl font-medium flex items-center gap-2 transition-all shadow-lg shadow-emerald-500/30 hover:scale-105">
                Ke Simulator Utama
                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const stepsData = @json($steps ?? []);

    function highlightCell(r, c, className) {
        const el = document.getElementById(`cell-${r}-${c}`);
        if(el) {
            if((el.classList.contains('hl-input') && className === 'hl-output') || 
               (el.classList.contains('hl-output') && className === 'hl-input')) {
                el.classList.remove('hl-input', 'hl-output');
                el.classList.add('hl-both');
            } else {
                el.classList.add(className);
            }
        }
    }

    function clearHighlights() {
        document.querySelectorAll('.cell-base').forEach(cell => {
            cell.classList.remove('hl-input', 'hl-output', 'hl-both');
        });
    }

    function highlightStep(index) {
        clearHighlights();
        if(stepsData[index]) {
            const s = stepsData[index];
            highlightCell(s.pos_a[0], s.pos_a[1], 'hl-input');
            highlightCell(s.pos_b[0], s.pos_b[1], 'hl-input');
            highlightCell(s.pos_out_a[0], s.pos_out_a[1], 'hl-output');
            highlightCell(s.pos_out_b[0], s.pos_out_b[1], 'hl-output');
        }
    }
</script>
@endpush
