<!-- resources/views/purchasing/print.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Cetak Manifes Dana - {{ $requestData->doc_number }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-white text-black p-8 font-sans max-w-4xl mx-auto">

    <!-- Tombol Cetak (Akan Otomatis Hilang saat di Kertas) -->
    <div class="print:hidden mb-6 flex justify-end">
        <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white font-bold rounded text-xs uppercase shadow">
            Jalankan Cetak Kertas / Simpan PDF
        </button>
    </div>

    <!-- Header Dokumen Perusahaan -->
    <div class="border-b-4 border-black pb-4 mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-xl font-extrabold tracking-tight uppercase">{{ $requestData->user->company->name ?? 'PT. ANDALAN GLOBAL SERVICES' }}</h1>
            <p class="text-xs text-gray-600">Departemen / Unit Kerja: {{ $requestData->user->department->name ?? '-' }}</p>
        </div>
        <div class="text-right">
            <h2 class="text-lg font-bold text-gray-800">BUKTI PERMINTAAN DANA</h2>
            <p class="text-xs font-mono font-bold mt-1">No: {{ $requestData->doc_number }}</p>
        </div>
    </div>

    <!-- Rincian Identitas Form -->
    <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
        <div>
            <p><span class="font-bold text-gray-600 inline-block w-32">Nama Pengaju</span>: {{ $requestData->user->name }}</p>
            <p><span class="font-bold text-gray-600 inline-block w-32">Judul Keperluan</span>: {{ $requestData->title }}</p>
            <p><span class="font-bold text-gray-600 inline-block w-32">Tingkat Urgensi</span>: {{ $requestData->urgency }}</p>
        </div>
        <div class="bg-gray-50 p-3 rounded border border-gray-300">
            <p class="font-bold text-xs uppercase text-gray-700 mb-1">Informasi Transfer Bank:</p>
            <p class="text-xs">Bank: <span class="font-bold">{{ $requestData->bank_name }}</span></p>
            <p class="text-xs">Rekening: <span class="font-bold">{{ $requestData->bank_account_number }}</span></p>
            <p class="text-xs">Atas Nama: <span class="font-bold">{{ $requestData->bank_account_name }}</span></p>
        </div>
    </div>

    <!-- Tabel Rincian Barang -->
    <table class="w-full text-sm text-left border-collapse border border-gray-400 mb-6">
        <thead>
            <tr class="bg-gray-100 border-b border-gray-400">
                <th class="p-2 border border-gray-400">Deskripsi Barang / Jasa</th>
                <th class="p-2 border border-gray-400 w-16 text-center">Qty</th>
                <th class="p-2 border border-gray-400 w-20 text-center">Satuan</th>
                <th class="p-2 border border-gray-400 text-right">Harga Satuan</th>
                <th class="p-2 border border-gray-400 text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($requestData->items as $item)
                <tr>
                    <td class="p-2 border border-gray-400">{{ $item->item_name }}</td>
                    <td class="p-2 border border-gray-400 text-center">{{ $item->quantity }}</td>
                    <td class="p-2 border border-gray-400 text-center">{{ $item->unit }}</td>
                    <td class="p-2 border border-gray-400 text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="p-2 border border-gray-400 text-right font-bold">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr class="bg-gray-50 font-extrabold text-base">
                <td colspan="4" class="p-2 border border-gray-400 text-right">TOTAL PENCAIRAN DANA:</td>
                <td class="p-2 border border-gray-400 text-right text-blue-900">Rp {{ number_format($requestData->amount, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="mb-12">
        <p class="text-xs font-bold text-gray-500 uppercase mb-1">Catatan Tambahan:</p>
        <p class="text-sm bg-gray-50 p-3 rounded border border-dashed">{{ $requestData->description }}</p>
    </div>

    <!-- Kolom Tanda Tangan Berdampingan Fisik Cap -->
    <div class="grid grid-cols-3 gap-4 text-center text-xs mt-12">
        <div>
            <p class="text-gray-500 mb-16">Diajukan Oleh,</p>
            <p class="font-bold underline">{{ $requestData->user->name }}</p>
            <p class="text-gray-500 text-[10px]">Staff Pemohon</p>
        </div>
        <div>
            <p class="text-gray-500 mb-16">Mengetahui / Menyetujui,</p>
            <p class="font-bold underline">_______________________</p>
            <p class="text-gray-500 text-[10px]">Manager / Direktur Divisi</p>
        </div>
        <div>
            <p class="text-gray-500 mb-16">Diverifikasi & Dicairkan,</p>
            <p class="font-bold underline">_______________________</p>
            <p class="text-gray-500 text-[10px]">Direktur Finance (Cap Lunas)</p>
        </div>
    </div>

</body>
</html>
