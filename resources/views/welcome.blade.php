@extends('layouts.app')

@section('title', 'Simulator - Playfair Cipher')
@section('header_title', 'Simulator Playfair Cipher')

@section('content')
        <header class="text-center mb-10 pt-4">
            <h1 class="text-4xl md:text-5xl font-bold mb-4 tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500 dark:from-emerald-400 dark:to-teal-200 drop-shadow-sm">
                UTS Kriptografi
            </h1>
            <p class="text-slate-500 dark:text-slate-400 max-w-2xl mx-auto text-lg uppercase tracking-widest font-medium">
                Playfair Cipher Simulator
            </p>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Kolom Kiri: Kunci & Matriks -->
            <div class="lg:col-span-5 space-y-6">
                <!-- Kartu Input Kunci -->
                <div class="bg-white/80 dark:bg-slate-900/60 backdrop-blur-xl border border-slate-200/80 dark:border-slate-700/50 rounded-2xl p-6 shadow-xl dark:shadow-2xl transition-all hover:border-emerald-500/30 dark:hover:border-emerald-500/30">
                    <h2 class="text-xl font-semibold mb-5 flex items-center gap-2 text-slate-800 dark:text-white">
                        <svg class="w-5 h-5 text-emerald-500 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                        Kunci Enkripsi
                    </h2>
                    
                    <form method="POST" action="{{ route('generate-matrix') }}">
                        @csrf
                        <div class="relative group">
                            <input type="text" name="key" required value="{{ $key ?? '' }}" 
                                placeholder="Masukkan kunci rahasia Anda" 
                                class="w-full bg-white dark:bg-slate-950/50 border border-slate-300 dark:border-slate-700 rounded-xl px-4 py-3 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all uppercase font-medium shadow-sm dark:shadow-none">
                        </div>
                        
                        @error('key')
                            <p class="text-red-500 dark:text-red-400 text-sm mt-2 font-medium">{{ $message }}</p>
                        @enderror

                        <button type="submit" class="mt-4 w-full bg-gradient-to-r from-emerald-500 to-teal-400 dark:from-emerald-600 dark:to-teal-500 hover:from-emerald-600 hover:to-teal-500 dark:hover:from-emerald-500 dark:hover:to-teal-400 text-white font-medium py-3 px-4 rounded-xl shadow-lg shadow-emerald-500/30 dark:shadow-emerald-900/40 active:scale-[0.98] transition-all transform flex justify-center items-center gap-2">
                            <span>Buat Matriks</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </button>
                    </form>
                </div>

                <!-- Kartu Tampilan Matriks -->
                @isset($matrix)
                    <div class="bg-white/80 dark:bg-slate-900/60 backdrop-blur-xl border border-slate-200/80 dark:border-slate-700/50 rounded-2xl p-6 shadow-xl dark:shadow-2xl animate-[fadeIn_0.5s_ease-out]">
                        <h3 class="text-lg font-medium text-slate-700 dark:text-slate-300 mb-4 flex items-center justify-between">
                            <span>Matriks Playfair (5x5)</span>
                            <span class="text-xs bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 px-2 py-1 rounded-md border border-slate-200 dark:border-slate-700">J menjadi I</span>
                        </h3>
                        
                        <div class="grid grid-cols-5 gap-2 relative" id="matrix-grid">
                            @foreach($matrix as $r => $row)
                                @foreach($row as $c => $char)
                                    <div id="cell-{{$r}}-{{$c}}" class="cell-base aspect-square flex items-center justify-center bg-slate-50 dark:bg-slate-800/80 rounded-lg border border-slate-200 dark:border-slate-700 font-mono text-xl font-bold text-slate-700 dark:text-emerald-50 cursor-default hover:bg-slate-100 dark:hover:bg-slate-700 hover:-translate-y-0.5 transition-transform shadow-sm dark:shadow-none">
                                        {{ $char }}
                                    </div>
                                @endforeach
                            @endforeach
                        </div>
                    </div>
                @endisset
            </div>

            <!-- Kolom Kanan: Pesan & Hasil -->
            <div class="lg:col-span-7 space-y-6">
                <!-- Kartu Form Aksi -->
                <div class="bg-white/80 dark:bg-slate-900/60 backdrop-blur-xl border border-slate-200/80 dark:border-slate-700/50 rounded-2xl p-6 shadow-xl dark:shadow-2xl">
                    <h2 class="text-xl font-semibold mb-5 flex items-center gap-2 text-slate-800 dark:text-white">
                        <svg class="w-5 h-5 text-blue-500 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                        Pemrosesan Pesan
                    </h2>

                    @if(!isset($matrix))
                        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800/50 text-blue-700 dark:text-blue-300 px-4 py-3 rounded-lg flex items-start gap-3 mb-4">
                            <svg class="w-5 h-5 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p class="text-sm">Silakan masukkan Kunci dan <b>Buat Matriks</b> pada panel kiri terlebih dahulu untuk memulai enkripsi atau dekripsi.</p>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('encrypt-message') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">Metode Enkripsi / Dekripsi</label>
                            <select name="method" {{ !isset($matrix) ? 'disabled' : '' }} class="w-full bg-white dark:bg-slate-950/50 border border-slate-300 dark:border-slate-700 rounded-xl px-4 py-3 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all shadow-sm dark:shadow-none mb-4 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer appearance-none">
                                <option value="standard" {{ (isset($method) && $method == 'standard') ? 'selected' : '' }}>Baris + Kolom (Standar)</option>
                                <option value="col_only" {{ (isset($method) && $method == 'col_only') ? 'selected' : '' }}>Kolom Saja</option>
                                <option value="rect_only" {{ (isset($method) && $method == 'rect_only') ? 'selected' : '' }}>Persegi Saja (Rectangle Only)</option>
                            </select>

                            <textarea name="message" rows="4" required 
                                placeholder="Ketik pesan Anda di sini..." 
                                {{ !isset($matrix) ? 'disabled' : '' }}
                                class="w-full bg-white dark:bg-slate-950/50 border border-slate-300 dark:border-slate-700 rounded-xl px-4 py-3 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500 transition-all resize-y uppercase font-mono disabled:opacity-50 disabled:cursor-not-allowed disabled:bg-slate-100 shadow-sm dark:shadow-none"
                            >{{ $inputMessage ?? '' }}</textarea>
                            @error('message')
                                <p class="text-red-500 dark:text-red-400 text-sm mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <button type="submit" name="action" value="encrypt" {{ !isset($matrix) ? 'disabled' : '' }} class="bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-800 dark:text-white font-medium py-3 px-4 rounded-xl transition-all flex justify-center items-center gap-2 group disabled:opacity-50 disabled:cursor-not-allowed shadow-sm dark:shadow-none">
                                <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                Enkripsi
                            </button>
                            <button type="submit" name="action" value="decrypt" {{ !isset($matrix) ? 'disabled' : '' }} class="bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-800 dark:text-white font-medium py-3 px-4 rounded-xl transition-all flex justify-center items-center gap-2 group disabled:opacity-50 disabled:cursor-not-allowed shadow-sm dark:shadow-none">
                                <svg class="w-4 h-4 text-rose-500 dark:text-rose-400 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path></svg>
                                Dekripsi
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Kartu Hasil -->
                @isset($encrypted)
                    <div class="bg-gradient-to-br from-white to-slate-50 dark:from-slate-900/80 dark:to-slate-900/80 backdrop-blur-xl border {{ $actionTaken == 'encrypt' ? 'border-emerald-300 dark:border-emerald-500/40' : 'border-rose-300 dark:border-rose-500/40' }} rounded-2xl p-6 shadow-xl dark:shadow-2xl animate-[slideUp_0.4s_ease-out] relative">
                        <div class="absolute inset-0 bg-gradient-to-br {{ $actionTaken == 'encrypt' ? 'from-emerald-50/50 dark:from-emerald-500/5' : 'from-rose-50/50 dark:from-rose-500/5' }} rounded-2xl pointer-events-none"></div>

                        <div class="flex justify-between items-center mb-4 relative z-10">
                            <h3 class="text-lg font-bold text-slate-800 dark:text-slate-200 flex items-center">
                                Hasil <span class="text-sm font-medium text-slate-500 dark:text-slate-400 ml-3 bg-white/60 dark:bg-slate-800/60 px-2 py-0.5 rounded border border-slate-200 dark:border-slate-700">(Telah di-{{ $actionTaken == 'encrypt' ? 'enkripsi' : 'dekripsi' }})</span>
                            </h3>
                            <button onclick="copyToClipboard()" class="text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 p-2 rounded-lg transition-all focus:outline-none focus:ring-2 focus:ring-slate-300 dark:focus:ring-slate-500 border border-slate-200 dark:border-transparent tooltip-trigger group" title="Salin ke clipboard">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                <span class="absolute -top-10 right-0 bg-slate-800 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none shadow-lg" id="copy-tooltip">Salin</span>
                            </button>
                        </div>
                        
                        <div class="p-4 bg-white dark:bg-slate-950/80 rounded-xl border border-slate-200 dark:border-slate-800 relative z-10 min-h-[80px] flex items-center shadow-inner dark:shadow-none">
                            <p id="result-text" class="font-mono text-2xl font-bold tracking-widest {{ $actionTaken == 'encrypt' ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }} break-words w-full">{{ $encrypted }}</p>
                        </div>
                    </div>
                @endisset

                <!-- Panel Visualisasi -->
                @isset($steps)
                <div class="bg-white/90 dark:bg-slate-900/80 backdrop-blur-xl border border-purple-200 dark:border-purple-500/30 rounded-2xl p-6 shadow-xl dark:shadow-2xl mt-6 animate-[slideUp_0.6s_ease-out]">
                    <h3 class="text-lg font-semibold text-purple-700 dark:text-purple-300 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Visualisasi Algoritma
                    </h3>

                    <div class="flex flex-col items-center justify-center space-y-4">
                        <!-- Navigasi -->
                        <div class="flex items-center gap-4 bg-slate-50 dark:bg-slate-950/50 p-2 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm dark:shadow-none">
                            <button id="btn-prev" class="p-2 rounded-lg bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 disabled:opacity-50 disabled:cursor-not-allowed transition border border-slate-200 dark:border-transparent" onclick="prevStep()">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                            </button>
                            
                            <div class="font-mono text-sm px-4 flex items-center gap-1 text-slate-600 dark:text-slate-400">
                                Langkah <span id="current-step-display" class="font-bold text-slate-800 dark:text-white text-lg">0</span> / <span id="total-steps-display" class="font-bold">{{ count($steps) }}</span>
                            </div>

                            <button id="btn-next" class="p-2 rounded-lg bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 disabled:opacity-50 disabled:cursor-not-allowed transition border border-slate-200 dark:border-transparent" onclick="nextStep()">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </button>
                        </div>

                        <!-- Panel Deskripsi -->
                        <div class="bg-white dark:bg-black/40 border border-slate-200 dark:border-slate-700 rounded-lg p-4 w-full text-center min-h-[120px] flex flex-col justify-center shadow-inner dark:shadow-none">
                            <div id="vis-pair-info" class="flex justify-center items-center gap-4 mb-3 opacity-50 transition-opacity duration-300">
                                <div class="px-3 py-1 bg-blue-50 dark:bg-blue-500/20 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-500/30 rounded font-mono text-xl font-bold shadow-sm dark:shadow-none" id="vis-in">--</div>
                                <svg class="w-5 h-5 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                <div class="px-3 py-1 bg-emerald-50 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-500/30 rounded font-mono text-xl font-bold shadow-sm dark:shadow-none" id="vis-out">--</div>
                            </div>
                            <p id="rule-description" class="text-slate-600 dark:text-slate-300 text-sm font-medium leading-relaxed">Klik [ > ] untuk memulai visualisasi penyandian teks.</p>
                        </div>
                    </div>
                </div>
                @endisset


                
            </div>
            
        </div>

        <!-- Tabel Hasil Tahapan (Full Width) -->
        @isset($steps)
        <div class="bg-white/90 dark:bg-slate-900/80 backdrop-blur-xl border border-slate-200 dark:border-slate-700/50 rounded-2xl p-6 shadow-xl dark:shadow-2xl mt-8 animate-[slideUp_0.8s_ease-out] overflow-x-auto">
            <h3 class="text-lg font-semibold text-slate-800 dark:text-slate-200 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                Tabel Rekapitulasi Tahapan
            </h3>
            
            <div class="overflow-hidden rounded-xl border border-slate-200 dark:border-slate-700/50">
                <table class="w-full text-sm text-left text-slate-600 dark:text-slate-400">
                    <thead class="text-xs text-slate-700 uppercase bg-slate-50 dark:bg-slate-800/80 dark:text-slate-300">
                        <tr>
                            <th scope="col" class="px-6 py-4">Pasangan Awal</th>
                            <th scope="col" class="px-6 py-4">Posisi Awal [B, K]</th>
                            <th scope="col" class="px-6 py-4">Keterangan / Aturan</th>
                            <th scope="col" class="px-6 py-4">Posisi Akhir [B, K]</th>
                            <th scope="col" class="px-6 py-4">Final Sementara</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($steps as $index => $step)
                            @php
                                $ruleName = '';
                                if ($step['rule'] == 'row') $ruleName = 'Satu Baris (Geser Horizontal)';
                                elseif ($step['rule'] == 'col') $ruleName = 'Satu Kolom (Geser Vertikal)';
                                elseif ($step['rule'] == 'rect') $ruleName = 'Bentuk Persegi (Tukar Kolom)';
                                elseif ($step['rule'] == 'col_only') $ruleName = 'Metode Kolom Saja';
                                elseif ($step['rule'] == 'rect_only_keep') $ruleName = 'Bukan Persegi (Tetap)';
                            @endphp
                            <tr class="bg-white border-b dark:bg-slate-900/40 dark:border-slate-800/80 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors last:border-0">
                                <td class="px-6 py-4 font-mono font-bold text-slate-800 dark:text-white whitespace-nowrap text-base">
                                    {{ $step['pair_in'] }}
                                </td>
                                <td class="px-6 py-4 font-mono text-sm whitespace-nowrap">
                                    <span class="text-blue-600 dark:text-blue-400 font-bold">{{ $step['pair_in'][0] }}</span>: [{{ $step['pos_a'][0] }}, {{ $step['pos_a'][1] }}]<br>
                                    <span class="text-blue-600 dark:text-blue-400 font-bold">{{ $step['pair_in'][1] }}</span>: [{{ $step['pos_b'][0] }}, {{ $step['pos_b'][1] }}]
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="bg-indigo-100 text-indigo-800 text-xs font-medium px-3 py-1.5 rounded-md dark:bg-indigo-900/50 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-800/50">
                                        {{ $ruleName }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-mono text-sm whitespace-nowrap">
                                    <span class="text-emerald-600 dark:text-emerald-400 font-bold">{{ $step['pair_out'][0] }}</span>: [{{ $step['pos_out_a'][0] }}, {{ $step['pos_out_a'][1] }}]<br>
                                    <span class="text-emerald-600 dark:text-emerald-400 font-bold">{{ $step['pair_out'][1] }}</span>: [{{ $step['pos_out_b'][0] }}, {{ $step['pos_out_b'][1] }}]
                                </td>
                                <td class="px-6 py-4 font-mono font-bold text-emerald-600 dark:text-emerald-400 whitespace-nowrap text-base">
                                    {{ $step['pair_out'] }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endisset

    </div>

@endsection

@push('scripts')
    <script>
        // Copy Clipboard
        function copyToClipboard() {
            const text = document.getElementById('result-text').innerText;
            navigator.clipboard.writeText(text).then(() => {
                const tooltip = document.getElementById('copy-tooltip');
                tooltip.innerText = 'Tersalin!';
                tooltip.classList.remove('opacity-0');
                tooltip.classList.add('opacity-100');
                setTimeout(() => { tooltip.innerText = 'Salin'; if(!document.querySelector('.tooltip-trigger:hover')) { tooltip.classList.remove('opacity-100'); tooltip.classList.add('opacity-0'); } }, 2000);
            }).catch(() => alert('Gagal disalin!'));
        }

        // Logika Visualisasi
        @isset($steps)
        const steps = @json($steps);
        const actionTaken = '{{ $actionTaken ?? "encrypt" }}';
        let currentStep = -1; // -1 berarti belum mulai

        function updateUI() {
            // Update tombol
            document.getElementById('btn-prev').disabled = currentStep < 0;
            document.getElementById('btn-next').disabled = currentStep >= steps.length - 1;
            document.getElementById('current-step-display').innerText = currentStep + 1;

            // Bersihkan Sorotan
            document.querySelectorAll('.cell-base').forEach(cell => {
                cell.classList.remove('hl-input', 'hl-output', 'hl-both');
            });

            const inBox = document.getElementById('vis-in');
            const outBox = document.getElementById('vis-out');
            const infoWrap = document.getElementById('vis-pair-info');
            const desc = document.getElementById('rule-description');

            if (currentStep < 0) {
                inBox.innerText = '--';
                outBox.innerText = '--';
                infoWrap.classList.add('opacity-50');
                desc.innerText = "Klik [ > ] untuk memulai visualisasi penyandian teks.";
                return;
            }

            infoWrap.classList.remove('opacity-50');
            const s = steps[currentStep];
            
            inBox.innerText = s.pair_in;
            outBox.innerText = s.pair_out;

            const shiftWord = actionTaken === 'encrypt' ? 'kanan' : 'kiri';
            const shiftColWord = actionTaken === 'encrypt' ? 'bawah' : 'atas';

            if (s.rule === 'row') {
                desc.innerHTML = `Karakter <b class="text-blue-600 dark:text-blue-400">${s.pair_in[0]}</b> dan <b class="text-blue-600 dark:text-blue-400">${s.pair_in[1]}</b> berada pada <b class="text-slate-800 dark:text-white">BARIS</b> yang sama. <br>Ambil karakter yang berada tepat di sebelah <b class="text-slate-800 dark:text-white">${shiftWord}</b> mereka.`;
            } else if (s.rule === 'col') {
                desc.innerHTML = `Karakter <b class="text-blue-600 dark:text-blue-400">${s.pair_in[0]}</b> dan <b class="text-blue-600 dark:text-blue-400">${s.pair_in[1]}</b> berada pada <b class="text-slate-800 dark:text-white">KOLOM</b> yang sama. <br>Ambil karakter yang berada tepat di <b class="text-slate-800 dark:text-white">${shiftColWord}</b> mereka.`;
            } else if (s.rule === 'col_only') {
                desc.innerHTML = `Menggunakan <b class="text-slate-800 dark:text-white">METODE KOLOM SAJA</b>, karakter <b class="text-blue-600 dark:text-blue-400">${s.pair_in[0]}</b> dan <b class="text-blue-600 dark:text-blue-400">${s.pair_in[1]}</b> langsung digeser secara vertikal. <br>Karakter diambil tepat di <b class="text-slate-800 dark:text-white">${shiftColWord}</b> mereka (otomatis wrap-around jika berada di ujung).`;
            } else if (s.rule === 'rect_only_keep') {
                desc.innerHTML = `Menggunakan <b class="text-slate-800 dark:text-white">METODE PERSEGI SAJA</b>, namun karakter <b class="text-blue-600 dark:text-blue-400">${s.pair_in[0]}</b> dan <b class="text-blue-600 dark:text-blue-400">${s.pair_in[1]}</b> tidak bersilangan membentuk persegi. <br>Oleh karena itu, posisinya tidak bergeser (dibiarkan tetap).`;
            } else {
                desc.innerHTML = `Karakter <b class="text-blue-600 dark:text-blue-400">${s.pair_in[0]}</b> dan <b class="text-blue-600 dark:text-blue-400">${s.pair_in[1]}</b> membentuk bangunan <b class="text-slate-800 dark:text-white">PERSEGI</b>. <br>Ambil karakter pada baris yang sama namun di sudut berlawanan posisinya.`;
            }

            highlightCell(s.pos_a[0], s.pos_a[1], 'hl-input');
            highlightCell(s.pos_b[0], s.pos_b[1], 'hl-input');
            
            highlightCell(s.pos_out_a[0], s.pos_out_a[1], 'hl-output');
            highlightCell(s.pos_out_b[0], s.pos_out_b[1], 'hl-output');
        }

        function highlightCell(r, c, className) {
            const el = document.getElementById(`cell-${r}-${c}`);
            if(el) {
                if((el.classList.contains('hl-input') && className === 'hl-output') || (el.classList.contains('hl-output') && className === 'hl-input')) {
                    el.classList.remove('hl-input', 'hl-output');
                    el.classList.add('hl-both');
                } else {
                    el.classList.add(className);
                }
            }
        }

        function nextStep() {
            if (currentStep < steps.length - 1) {
                currentStep++;
                updateUI();
            }
        }

        function prevStep() {
            if (currentStep >= 0) {
                currentStep--;
                updateUI();
            }
        }

        // Init
        updateUI();
        @endisset
    </script>
@endpush
