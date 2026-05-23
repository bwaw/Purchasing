<!-- resources/views/purchasing/approval.blade.php -->
<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 text-sm text-green-800 rounded-lg bg-green-50 border border-green-200">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200">
                <div class="mb-6">
                    <h2 class="text-xl font-bold text-gray-800">Persetujuan Dokumen (Approval)</h2>
                    <p class="text-xs text-gray-500">Tinjau rincian nota pengajuan dana dan hasil rekomendasi kecerdasan buatan Gemini AI sebelum memberikan otorisasi keuangan.</p>
                </div>

                <div class="space-y-6">
                    @forelse($approvals as $app)
                        @php $req = $app->danaRequest; @endphp
                        <div class="border rounded-lg p-5 bg-gray-50 shadow-sm">
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 border-b pb-3 mb-4">
                                <div>
                                    <span class="text-xs font-mono bg-blue-100 text-blue-800 px-2 py-0.5 rounded font-bold">{{ $req->doc_number }}</span>
                                    <h3 class="text-base font-bold text-gray-900 mt-1">{{ $req->title }}</h3>
                                    <p class="text-xs text-gray-500">Diajukan oleh: <span class="font-semibold">{{ $req->user->name }}</span> | Tingkat Urgensi: <span class="font-bold text-red-600">{{ $req->urgency }}</span></p>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-500">Total Pengajuan Dana</p>
                                    <p class="text-lg font-extrabold text-gray-900">Rp {{ number_format($req->amount, 0, ',', '.') }}</p>
                                </div>
                            </div>

                            <!-- Ulasan AI Gemini -->
                            <div class="mb-4 p-3 rounded-lg border {{ str_contains($req->gemini_analysis, 'LAYAK') ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-amber-50 border-amber-200 text-amber-900' }}">
                                <div class="text-xs font-bold uppercase mb-1">🤖 Hasil Audit Gemini AI Assist:</div>
                                <p class="text-xs leading-relaxed">{{ $req->gemini_analysis }}</p>
                            </div>

                            <!-- Catatan Dokumen Fisik -->
                            <div class="mb-4 text-xs text-gray-700 bg-white p-3 rounded border">
                                <span class="font-bold block mb-1">Deskripsi Keperluan Keuangan:</span>
                                {{ $req->description }}
                            </div>

                            <!-- Aksi Keputusan Form -->
                            <div class="flex justify-between items-center bg-white p-3 rounded border">
                                <div>
                                    <span class="text-xs text-gray-500">Status Persetujuan Anda:</span>
                                    <span class="text-xs font-bold uppercase {{ $app->status === 'approved' ? 'text-green-600' : ($app->status === 'rejected' ? 'text-red-600' : 'text-amber-500') }}">
                                        {{ $app->status }}
                                    </span>
                                </div>

                                @if($app->status === 'pending')
                                    <div class="flex gap-2">
                                        <form action="{{ route('purchasing.approval-action', $req->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="px-3 py-1.5 bg-red-600 text-white rounded text-xs font-medium hover:bg-red-700 transition shadow-sm">Tolak (Reject)</button>
                                        </form>
                                        <form action="{{ route('purchasing.approval-action', $req->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="px-3 py-1.5 bg-green-600 text-white rounded text-xs font-medium hover:bg-green-700 transition shadow-sm">Setujui (Approve)</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-gray-500 text-sm border border-dashed rounded-lg bg-gray-50">
                            Tidak ada dokumen permintaan dana yang memerlukan persetujuan Anda saat ini.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
