<?php

namespace App\Http\Controllers;

use App\Models\DanaRequest;
use App\Models\DanaRequestItem;
use App\Models\DanaRequestApproval;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    // Tampilkan daftar pengajuan dana
    public function index()
    {
        $requests = DanaRequest::with('user')->latest()->get();
        return view('purchasing.index', compact('requests'));
    }

    // Tampilkan form pengajuan
    public function create()
    {
        $user = auth()->user();

        // Data default untuk form biasa
        $companies = [];
        $departments = [];
        $allUsers = [];

        // Jika yang login adalah Admin, ambil semua data master untuk dropdown
        if ($user->role === 'Admin') {
            $companies = \App\Models\Company::all();
            $departments = \App\Models\Department::all();
            // Load relasi company dan department agar data JavaScript di view tidak kosong
            $allUsers = \App\Models\User::with(['company', 'department'])->get();
        }

        return view('purchasing.create', compact('companies', 'departments', 'allUsers'));
    }

    // Simpan pengajuan dana + Analisis Gemini AI
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'urgency' => 'required|string',
            'description' => 'required|string',
            'bank_name' => 'nullable|string',
            'bank_account_name' => 'nullable|string',
            'bank_account_number' => 'nullable|string',
            'items' => 'required|array|min:1',
            'approvers' => 'required|array|min:1',
            'target_user_id' => 'nullable|exists:users,id', // Validasi input proxy admin
        ]);

        // Tentukan siapa user pengaju sebenarnya (bisa di-proxy oleh Admin)
        $applicantId = auth()->id();
        $isProxy = false;

        if (auth()->user()->role === 'Admin' && $request->filled('target_user_id')) {
            $applicantId = $request->target_user_id;
            $isProxy = true;
        }

        // Bungkus dengan Database Transaction agar aman jika salah satu proses gagal
        DB::transaction(function () use ($validated, $applicantId, $isProxy) {
            // 1. Hitung total nominal dari seluruh baris barang
            $totalAmount = 0;
            $itemsData = [];

            foreach ($validated['items'] as $item) {
                // Skrip pencegahan jika format input baris pertama berbeda indeks
                if (!isset($item['name']) && isset($validated['items']['name'])) {
                    $item = $validated['items'];
                }

                $qty = $item['qty'] ?? 1;
                $price = $item['price'] ?? 0;
                $subtotal = $qty * $price;
                $totalAmount += $subtotal;

                $itemsData[] = [
                    'item_name' => $item['name'] ?? 'Barang Tanpa Nama',
                    'quantity' => $qty,
                    'unit' => $item['unit'] ?? 'Unit',
                    'price' => $price,
                    'total' => $subtotal,
                ];

                // Keluar dari loop jika mendeteksi struktur input non-array index tunggal
                if (isset($validated['items']['name']) && !isset($validated['items'][0])) {
                    break;
                }
            }

            // 2. Buat Nomor Dokumen Otomatis (Contoh: REQ-202605-001)
            $docNumber = 'REQ-' . date('Ym') . '-' . str_pad(DanaRequest::count() + 1, 3, '0', STR_PAD_LEFT);

            // 3. Panggil Gemini AI untuk melakukan audit kelayakan anggaran awal
            $apiKey = env('GEMINI_API_KEY');
            $prompt = "Analisis kelayakan pengajuan dana berikut.\n" .
                      "Judul: {$validated['title']}\n" .
                      "Total Anggaran: Rp " . number_format($totalAmount, 0, ',', '.') . "\n" .
                      "Deskripsi: {$validated['description']}\n" .
                      "Berikan rekomendasi (LAYAK / PERLU TINJAUAN) di baris pertama, diikuti alasan singkat analisis efisiensi harganya.";

            try {
                $cleanApiKey = trim($apiKey);

                // OPTIMASI ANTI-503: Laravel otomatis mencoba ulang 3 kali dengan jeda 2000ms (2 detik) jika Google sibuk
                $response = Http::retry(3, 2000, function ($exception, $request) {
                    return $exception instanceof \Illuminate\Http\Client\ConnectionException || $exception->getCode() === 503;
                })->withHeaders([
                    'Content-Type' => 'application/json'
                ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$cleanApiKey}", [
                    'contents' => [
                        [
                            'parts' => [
                                [
                                    'text' => $prompt
                                ]
                            ]
                        ]
                    ]
                ]);

                if ($response->successful()) {
                    $responseData = $response->json();
                    $geminiResult = $responseData['candidates'][0]['content']['parts'][0]['text'] ?? 'Analisis otomatis gagal diproses.';
                } else {
                    // Jika setelah 3 kali mencoba tetap 503, berikan teks toleransi agar transaksi internal tetap bisa disimpan
                    $geminiResult = 'Rekomendasi AI tertunda: Server Google penuh (Code ' . $response->status() . '). Dokumen dialihkan ke verifikasi manual.';
                }

            } catch (\Exception $e) {
                $geminiResult = 'Rekomendasi AI tertunda: Gangguan jaringan lokal. Dokumen dialihkan ke verifikasi manual.';
            }


            // 4. Simpan Data Induk Permintaan Dana
            $danaRequest = DanaRequest::create([
                'user_id' => $applicantId, // Terpaku pada user pemilik anggaran
                'target_user_id' => $isProxy ? auth()->id() : null, // Mencatat ID Admin sebagai pembuat proxy jika ada
                'doc_number' => $docNumber,
                'title' => $validated['title'],
                'description' => $validated['description'],
                'amount' => $totalAmount,
                'urgency' => $validated['urgency'],
                'bank_name' => $validated['bank_name'],
                'bank_account_name' => $validated['bank_account_name'],
                'bank_account_number' => $validated['bank_account_number'],
                'status' => 'pending_manager',
                'gemini_analysis' => $geminiResult,
            ]);

            // 5. Simpan Semua Detail Item Barang
            foreach ($itemsData as $item) {
                $item['dana_request_id'] = $danaRequest->id;
                DanaRequestItem::create($item);
            }

            // 6. Simpan Alur Multi-Approval (Orang yang Mengetahui)
            foreach ($validated['approvers'] as $approverId) {
                DanaRequestApproval::create([
                    'dana_request_id' => $danaRequest->id,
                    'user_id' => $approverId,
                    'status' => 'pending',
                ]);
            }
        });

        return redirect()->route('purchasing.index')->with('success', 'Form pengajuan dana berhasil dikirim dan sedang dianalisis AI!');
    }

    // Tampilkan halaman approval khusus Manager
    public function approvalIndex()
    {
        $user = auth()->user();
        if (!in_array($user->role, ['Approver', 'Finance', 'Admin'])) {
            abort(403);
        }

        // Jika yang login adalah Direktur Finance, tampilkan dokumen berstatus pending_finance atau approved_finance
        if ($user->role === 'Finance') {
            $requestsForFinance = DanaRequest::with(['user.company', 'user.department'])
                ->whereIn('status', ['pending_finance', 'approved_finance', 'disbursed'])
                ->latest()
                ->get();
            return view('purchasing.finance-panel', compact('requestsForFinance'));
        }

        // Jika yang login adalah Manager biasa / Direktur Operasional
        $approvals = \App\Models\DanaRequestApproval::where('user_id', auth()->id())
            ->with('danaRequest.user')
            ->latest()
            ->get();

        return view('purchasing.approval', compact('approvals'));
    }

    // Proses Aksi Approve atau Reject oleh Manager
    public function approvalAction(Request $request, $id)
    {
        $validated = $request->validate(['status' => 'required|in:approved,rejected']);

        $approval = \App\Models\DanaRequestApproval::where('user_id', auth()->id())
            ->where('dana_request_id', $id)
            ->firstOrFail();

        $approval->update([
            'status' => $validated['status'],
            'action_at' => now(),
        ]);

        // Cek status kolektif manager yang dicentang di form
        $allApprovals = \App\Models\DanaRequestApproval::where('dana_request_id', $id)->get();
        $isRejected = $allApprovals->contains('status', 'rejected');
        $isAllApproved = $allApprovals->every('status', 'approved');

        $danaRequest = DanaRequest::findOrFail($id);

        if ($isRejected) {
            $danaRequest->update(['status' => 'rejected']);
        } elseif ($isAllApproved) {
            // JIKA SEMUA MANAGER SETUJU -> NAIK KELAS KE DIREKTUR FINANCE
            $danaRequest->update(['status' => 'pending_finance']);
        }

        return redirect()->back()->with('success', 'Keputusan otorisasi berhasil disimpan.');
    }

    // Proses Otorisasi khusus Direktur Finance
    public function financeAction(Request $request, $id)
    {
        if (auth()->user()->role !== 'Finance' && auth()->user()->role !== 'Admin') abort(403);

        $validated = $request->validate(['action' => 'required|in:approve_doc,disburse_cash']);
        $danaRequest = DanaRequest::findOrFail($id);

        if ($validated['action'] === 'approve_doc') {
            // Langkah 1: Setujui Dokumen (Siap Cetak Verifikasi)
            $danaRequest->update(['status' => 'approved_finance']);
            return redirect()->back()->with('success', 'Dokumen disetujui Direktur Finance. Silakan cetak untuk verifikasi fisik.');
        } elseif ($validated['action'] === 'disburse_cash') {
            // Langkah 2: Proses Pencairan Mandiri (Dokumen Sudah Dicap)
            $danaRequest->update(['status' => 'disbursed']);
            return redirect()->back()->with('success', 'Status dokumen berhasil ditandai TELAH CAIR.');
        }
    }

    // Fitur Cetak Form / Cetak Manifes Transfer Bank
    public function printDocument($id)
    {
        $requestData = DanaRequest::with(['items', 'user.company', 'user.department'])->findOrFail($id);

        // Proteksi: Dokumen baru bisa dicetak jika sudah di-approve finance / disburse
        if (!in_array($requestData->status, ['approved_finance', 'disbursed']) && auth()->user()->role !== 'Admin') {
            return redirect()->back()->with('error', 'Dokumen belum mendapatkan verifikasi cetak dari Direktur Finance.');
        }

        return view('purchasing.print', compact('requestData'));
    }
}
