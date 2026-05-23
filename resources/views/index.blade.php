
<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Notifikasi Sukses -->
            @if(session('success'))
                <div class="mb-4 p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 border border-green-200" role="alert">
                    <span class="font-medium">Sukses!</span> {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Daftar Permintaan Dana</h2>
                        <p class="text-xs text-gray-500">Kelola dan tinjau seluruh pengajuan dana purchasing perusahaan.</p>
                    </div>
                    <a href="{{ route('purchasing.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700 shadow-sm transition">
                        + Buat Pengajuan Baru
                    </a>
                </div>

                <!-- Tabel Data -->
                <div class="relative overflow-x-auto shadow-sm sm:rounded-lg border">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                            <tr>
                                <th scope="col" class="px-6 py-3">No. Dokumen</th>
                                <th scope="col" class="px-6 py-3">Pengaju / Judul</th>
                                <th scope="col" class="px-6 py-3">Total Dana</th>
                                <th scope="col" class="px-6 py-3">Urgensi</th>
                                <th scope="col" class="px-6 py-3">Status</th>
                                <th scope="col" class="px-6 py-3">Rekomendasi Gemini AI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($requests as $req)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 font-mono text-xs text-gray-900 font-bold">
                                        {{ $req->doc_number }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-semibold text-gray-900">{{ $req->title }}</div>
                                        <div class="text-xs text-gray-500">Oleh: {{ $req->user->name }}</div>
                                    </td>
                                    <td class="px-6 py-4 font-medium text-gray-900">
                                        Rp {{ number_format($req->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 text-xs font-bold rounded {{ $req->urgency === 'URGENT' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ $req->urgency }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $req->status === 'approved' ? 'bg-green-100 text-green-800' : ($req->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                                            {{ str_replace('_', ' ', strtoupper($req->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 max-w-xs">
                                        <div class="p-2 rounded text-xs {{ str_contains($req->gemini_analysis, 'LAYAK') ? 'bg-emerald-50 border border-emerald-200 text-emerald-900' : 'bg-amber-50 border border-amber-200 text-amber-900' }}">
                                            {{ Str::limit($req->gemini_analysis, 120) }}
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                        Belum ada pengajuan dana yang dibuat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
