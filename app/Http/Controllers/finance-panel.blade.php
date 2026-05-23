<!-- resources/views/purchasing/finance-panel.blade.php -->
<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 text-sm text-green-800 rounded-lg bg-green-50 border border-green-200">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200">
                <div class="mb-6">
                    <h2 class="text-xl font-bold text-gray-800">Panel Direktur Finance</h2>
                    <p class="text-xs text-gray-500">Proses persetujuan keabsahan dokumen, cetak verifikasi, dan tandai rincian pencairan e-banking.</p>
                </div>

                <div class="space-y-4">
                    @forelse($requestsForFinance as $req)
                        <div class="border rounded-lg p-4 bg-gray-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                            <div>
                                <span class="text-xs font-mono bg-blue-100 text-blue-800 px-2 py-0.5 rounded font-bold">{{ $req->doc_number }}</span>
                                <h3 class="text-sm font-bold text-gray-900 mt-1">{{ $req->title }}</h3>
                                <p class="text-xs text-gray-500">Pengaju: {{ $req->user->name }} | Bank Tujuan: <span class="font-semibold text-gray-800">{{ $req->bank_name }} - {{ $req->bank_account_number }} (a/n {{ $req->bank_account_name }})</span></p>
                            </div>

                            <div class="text-right">
                                <span class="text-xs text-gray-400 block">Total Dana</span>
                                <span class="text-base font-extrabold text-gray-900 block">Rp {{ number_format($req->amount, 0, ',', '.') }}</span>
                            </div>

                            <!-- Blok Tombol Aksi Sesuai Workflow Tahapan -->
                            <div class="flex items-center gap-2">
                                @if($req->status === 'pending_finance')
                                    <!-- Tahap 1: Verifikasi Dokumen Masuk -->
                                    <form action="{{ route('purchasing.finance-action', $req->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="action" value="approve_doc">
                                        <button type="submit" class="px-3 py-1.5 bg-blue-600 text-white rounded text-xs font-medium hover:bg-blue-700 shadow-sm">Setujui Dokumen</button>
                                    </form>
                                @endif

                                @if($req->status === 'approved_finance')
                                    <!-- Tahap 2: Dokumen Disetujui -> Aktifkan Fitur Cetak -->
                                    <a href="{{ route('purchasing.print', $req->id) }}" target="_blank" class="px-3 py-1.5 bg-gray-800 text-white rounded text-xs font-medium hover:bg-gray-700 shadow-sm">
                                        🖨️ Cetak Formulir
                                    </a>
                                    <!-- Tahap 3: Proses Cairkan setelah Dicap Fisik -->
                                    <form action="{{ route('purchasing.finance-action', $req->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="action" value="disburse_cash">
                                        <button type="submit" class="px-3 py-1.5 bg-emerald-600 text-white rounded text-xs font-medium hover:bg-emerald-700 shadow-sm">Proses Cairkan (E-Banking)</button>
                                    </form>
                                @endif

                                @if($req->status === 'disbursed')
                                    <!-- Tahap Akhir: Selesai Dicairkan -->
                                    <span class="px-3 py-1 bg-green-100 text-green-800 border border-green-200 text-xs font-bold rounded-full">
                                        ✅ SELESAI DICAIRKAN
                                    </span>
                                    <a href="{{ route('purchasing.print', $req->id) }}" target="_blank" class="px-2.5 py-1 text-[11px] font-medium text-gray-600 bg-white border rounded hover:bg-gray-50">Manifes Bank</a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-center py-6 text-xs text-gray-500 bg-white border border-dashed rounded-lg">Belum ada antrean pengajuan dana untuk Direktur Finance.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
