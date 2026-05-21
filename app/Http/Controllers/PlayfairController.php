<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PlayfairController extends Controller
{
    public function generateMatrix(Request $request)
    {
        $request->validate([
            'key' => 'required|string'
        ], [
            'key.required' => 'Kunci wajib diisi.',
            'key.string' => 'Kunci harus berupa teks.'
        ]);
        $key = strtoupper(str_replace('J', 'I', $request->key));
        // Remove spaces and non-alphabet chars
        $key = preg_replace('/[^A-Z]/', '', $key);
        
        $request->session()->put('playfair_key', $key);
        
        $matrix = $this->createMatrix($key);
        return view('welcome', compact('matrix', 'key'));
    }

    public function encryptMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'action' => 'required|in:encrypt,decrypt',
            'method' => 'required|in:standard,col_only,rect_only'
        ], [
            'message.required' => 'Pesan wajib diisi.',
            'message.string' => 'Pesan harus berupa teks.',
            'action.required' => 'Aksi pengolahan tidak valid.',
            'action.in' => 'Pilihan aksi hanya enkripsi atau dekripsi.',
            'method.required' => 'Metode algoritma harus dipilih.',
            'method.in' => 'Metode algoritma yang dipilih tidak valid.'
        ]);

        $message = strtoupper(str_replace('J', 'I', $request->message));
        $action = $request->action;
        $method = $request->method;
        
        $key = $request->session()->get('playfair_key', 'SECRET');
        $matrix = $this->createMatrix($key);

        if ($action === 'encrypt') {
            $preprocessed = $this->preprocessMessage($message);
            $algorithmResult = $this->playfairAlgorithm($preprocessed, $matrix, true, $method);
        } else {
            // Decryption expects already paired and formatted ciphertext.
            $cleanedMessage = preg_replace('/[^A-Z]/', '', $message);
            if (strlen($cleanedMessage) % 2 !== 0) {
                // Ciphertext must be even length
                $cleanedMessage .= 'X';
            }
            $algorithmResult = $this->playfairAlgorithm($cleanedMessage, $matrix, false, $method);
        }

        $result = $algorithmResult['result'];
        $steps = $algorithmResult['steps'];

        // Output as grouped by 2 characters for better readability
        $resultGrouped = implode(' ', str_split($result, 2));

        return view('welcome', [
            'encrypted' => $resultGrouped, 
            'matrix' => $matrix, 
            'key' => $key,
            'inputMessage' => $request->message,
            'actionTaken' => $action,
            'method' => $method,
            'steps' => $steps
        ]);
    }

    private function createMatrix($key)
    {
        $alphabet = range('A', 'Z');
        $alphabet = array_diff($alphabet, ['J']);
        $keyChars = array_unique(str_split($key));
        $matrixChars = array_merge($keyChars, array_diff($alphabet, $keyChars));

        return array_chunk($matrixChars, 5);
    }

    private function preprocessMessage($message)
    {
        $message = preg_replace('/[^A-Z]/', '', $message);
        $pairs = [];
        $i = 0;
        while ($i < strlen($message)) {
            $a = $message[$i];
            $b = ($i + 1 < strlen($message)) ? $message[$i + 1] : 'X';
            if ($a == $b) {
                $b = 'X';
                $i += 1;
            } else {
                $i += 2;
            }
            $pairs[] = $a . $b;
        }
        return implode('', $pairs);
    }

    private function playfairAlgorithm($text, $matrix, $isEncrypt, $method = 'standard')
    {
        $lookup = [];
        foreach ($matrix as $r => $row) {
            foreach ($row as $c => $char) {
                $lookup[$char] = [$r, $c];
            }
        }

        $result = '';
        $steps = [];
        $shift = $isEncrypt ? 1 : 4; // +1 % 5 for encrypt, +4 % 5 (equivalent to -1) for decrypt

        for ($i = 0; $i < strlen($text); $i += 2) {
            $a = $text[$i];
            $b = $text[$i + 1];
            
            if (!isset($lookup[$a]) || !isset($lookup[$b])) continue;

            $ra = $lookup[$a][0]; $ca = $lookup[$a][1];
            $rb = $lookup[$b][0]; $cb = $lookup[$b][1];

            $outA = '';
            $outB = '';
            $rule = ''; 
            $ora = 0; $oca = 0; $orb = 0; $ocb = 0;

            if ($method === 'col_only') {
                // METODE 2: KOLOM SAJA
                // Semua pasangan huruf digeser hanya vertikal (ke bawah/atas) di kolom asalnya.
                // Rectangle dan baris sama diabaikan.
                $rule = 'col_only';
                $ora = ($ra + $shift) % 5; $oca = $ca;
                $orb = ($rb + $shift) % 5; $ocb = $cb;

            } elseif ($method === 'rect_only') {
                // METODE 3: PERSEGI SAJA
                // Hanya memproses letak berseberangan bila membentuk persegi. Jika berada dalam baris/kolom sama, posisinya tetap (copy).
                if ($ra != $rb && $ca != $cb) {
                    $rule = 'rect';
                    $ora = $ra; $oca = $cb;
                    $orb = $rb; $ocb = $ca;
                } else {
                    $rule = 'rect_only_keep';
                    $ora = $ra; $oca = $ca;
                    $orb = $rb; $ocb = $cb;
                }

            } else {
                // METODE 1: STANDAR (BARIS + KOLOM + RECTANGLE)
                if ($ra == $rb) {
                    // ATURAN 1 (BARIS SAMA):
                    // Jika dua huruf berada di baris yang sama, geser satu kolom ke kanan (atau ke kiri jika dekripsi).
                    // Wrap-around ditangani dengan operasi Modulo 5 (% 5).
                    $rule = 'row';
                    $ora = $ra; $oca = ($ca + $shift) % 5;
                    $orb = $rb; $ocb = ($cb + $shift) % 5;
                } elseif ($ca == $cb) {
                    // ATURAN 2 (KOLOM SAMA):
                    // Jika dua huruf berada di kolom yang sama, geser satu baris ke bawah (atau ke atas jika dekripsi).
                    // Wrap-around ditangani dengan operasi Modulo 5 (% 5).
                    $rule = 'col';
                    $ora = ($ra + $shift) % 5; $oca = $ca;
                    $orb = ($rb + $shift) % 5; $ocb = $cb;
                } else {
                    // ATURAN 3 (RECTANGLE / PERSEGI):
                    // Jika dua huruf membentuk sebuah persegi, tukarkan posisi kolom masing-masing huruf, sementara barisnya tetap.
                    // Aturan ini sama baik saat di mode enkripsi maupun dekripsi.
                    $rule = 'rect';
                    $ora = $ra; $oca = $cb;
                    $orb = $rb; $ocb = $ca;
                }
            }

            $outA = $matrix[$ora][$oca];
            $outB = $matrix[$orb][$ocb];
            $result .= $outA . $outB;

            $steps[] = [
                'pair_in' => $a . $b,
                'pos_a' => [$ra, $ca],
                'pos_b' => [$rb, $cb],
                'rule' => $rule,
                'pos_out_a' => [$ora, $oca],
                'pos_out_b' => [$orb, $ocb],
                'pair_out' => $outA . $outB
            ];
        }
        return ['result' => $result, 'steps' => $steps];
    }

    public function presentasiModuloEnkripsi(Request $request)
    {
        $keyInput = $request->input('key', 'KUNCI');
        $messageInput = $request->input('message', 'PESAN');
        
        $key = strtoupper(str_replace('J', 'I', $keyInput));
        $key = preg_replace('/[^A-Z]/', '', $key) ?: 'KUNCI';
        
        $message = strtoupper(str_replace('J', 'I', $messageInput));
        
        $matrix = $this->createMatrix($key);
        $preprocessed = $this->preprocessMessage($message) ?: 'XX';
        
        $algorithmResult = $this->playfairAlgorithm($preprocessed, $matrix, true, 'standard');
        
        return view('presentation.modulo_enkripsi', [
            'inputKey' => $keyInput,
            'inputMessage' => $messageInput,
            'matrix' => $matrix,
            'steps' => $algorithmResult['steps'],
            'resultMessage' => $algorithmResult['result']
        ]);
    }

    public function presentasiModuloDekripsi(Request $request)
    {
        $keyInput = $request->input('key', 'KUNCI');
        $messageInput = $request->input('message', 'QIVBMV');
        
        $key = strtoupper(str_replace('J', 'I', $keyInput));
        $key = preg_replace('/[^A-Z]/', '', $key) ?: 'KUNCI';
        
        $message = strtoupper(str_replace('J', 'I', $messageInput));
        $cleanedMessage = preg_replace('/[^A-Z]/', '', $message) ?: 'XX';
        if (strlen($cleanedMessage) % 2 !== 0) {
            $cleanedMessage .= 'X';
        }
        
        $matrix = $this->createMatrix($key);
        $algorithmResult = $this->playfairAlgorithm($cleanedMessage, $matrix, false, 'standard');
        
        return view('presentation.modulo_dekripsi', [
            'inputKey' => $keyInput,
            'inputMessage' => $messageInput,
            'matrix' => $matrix,
            'steps' => $algorithmResult['steps'],
            'resultMessage' => $algorithmResult['result']
        ]);
    }
}
