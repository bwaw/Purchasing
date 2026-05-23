<!-- resources/views/purchasing/create.blade.php -->
<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200">
                <h2 class="text-xl font-bold text-center border-b pb-4 mb-6">FORM PENGAJUAN DANA</h2>

                <form action="{{ route('purchasing.store') }}" method="POST">
                    @csrf

                    <!-- Grid Identitas Pengaju (Adaptif berdasarkan Role) -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200 text-gray-700">
                        @if(auth()->user()->role === 'Admin')
                            <!-- TAMPILAN JIKA LOGIN SEBAGAI ADMIN (BISA PILIH) -->
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1">Mengajukan Atas Nama (Karyawan)</label>
                                <select name="target_user_id" id="target_user_id" onchange="updateUserMeta(this)" class="w-full rounded border-gray-300 text-xs">
                                    <option value="">-- Pilih Karyawan --</option>
                                    @foreach($allUsers as $u)
                                        <option value="{{ $u->id }}" data-company="{{ $u->company->name ?? '-' }}" data-dept="{{ $u->department->name ?? '-' }}" {{ $u->id == auth()->id() ? 'selected' : '' }}>
                                            {{ $u->name }} ({{ $u->role }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1">Perusahaan</label>
                                <input type="text" id="admin_company_view" readonly value="{{ auth()->user()->company->name ?? '-' }}" class="w-full rounded border-gray-200 bg-gray-100 text-xs font-semibold text-gray-500">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1">Departemen / Unit</label>
                                <input type="text" id="admin_dept_view" readonly value="{{ auth()->user()->department->name ?? '-' }}" class="w-full rounded border-gray-200 bg-gray-100 text-xs font-semibold text-gray-500">
                            </div>
                        @else
                            <!-- TAMPILAN JIKA STAFF BIASA (READ-ONLY) -->
                            <div>
                                <span class="block text-xs font-bold uppercase tracking-wider text-gray-500">Nama Pengaju</span>
                                <span class="text-sm font-semibold text-gray-900 block mt-1">{{ auth()->user()->name }}</span>
                            </div>
                            <div>
                                <span class="block text-xs font-bold uppercase tracking-wider text-gray-500">Perusahaan</span>
                                <span class="text-sm font-semibold text-gray-900 block mt-1">{{ auth()->user()->company->name ?? 'Belum diatur' }}</span>
                            </div>
                            <div>
                                <span class="block text-xs font-bold uppercase tracking-wider text-gray-500">Departemen / Unit</span>
                                <span class="text-sm font-semibold text-gray-900 block mt-1">{{ auth()->user()->department->name ?? 'Belum diatur' }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- Grid Keperluan Dokumen -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Keperluan / Judul Pengajuan</label>
                            <input type="text" name="title" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Contoh: Angkut Barang dari Pasuruan ke Surabaya">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tingkat Urgensi</label>
                            <select name="urgency" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                <option value="NORMAL">NORMAL</option>
                                <option value="URGENT">URGENT</option>
                            </select>
                        </div>
                    </div>


                    <!-- Tabel Item Dinamis -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Detail Barang / Jasa</label>
                        <div class="overflow-x-auto border rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200" id="items-table">
                                <thead class="bg-gray-50 text-xs text-gray-500 uppercase">
                                    <tr>
                                        <th class="p-2 text-left">Nama Barang/Jasa</th>
                                        <th class="p-2 text-left w-20">Qty</th>
                                        <th class="p-2 text-left w-24">Satuan</th>
                                        <th class="p-2 text-left w-36">Harga Satuan</th>
                                        <!-- Tambah Header Baru -->
                                        <th class="p-2 text-left w-40">Total Harga</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200" id="table-body">
                                    <!-- Tambahkan class 'item-row' pada tag TR pertama ini -->
                                    <tr class="item-row">
                                        <td class="p-2">
                                            <input type="text" name="items[0][name]" required placeholder="Nama Barang/Jasa" class="w-full rounded border-gray-300 text-sm">
                                        </td>
                                        <td class="p-2 w-20">
                                            <input type="number" name="items[0][qty]" required value="1" min="1" oninput="calculateTotal(this)" class="w-full rounded border-gray-300 text-sm qty-input">
                                        </td>
                                        <td class="p-2 w-24">
                                            <input type="text" name="items[0][unit]" required value="Unit" class="w-full rounded border-gray-300 text-sm">
                                        </td>
                                        <td class="p-2 w-36">
                                            <input type="number" name="items[0][price]" required placeholder="Harga" oninput="calculateTotal(this)" class="w-full rounded border-gray-300 text-sm price-input">
                                        </td>
                                        <td class="p-2 w-40">
                                            <input type="text" readonly placeholder="Rp 0" class="w-full rounded border-gray-200 bg-gray-50 text-sm font-bold text-gray-700 total-input">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <button type="button" onclick="addRow()" class="mt-2 text-xs bg-gray-800 text-white px-3 py-1.5 rounded hover:bg-gray-700 shadow-sm transition">+ Tambah Baris Barang</button>
                    </div>

                    <!-- Informasi Rekening Transfer -->
                    <div class="bg-gray-50 p-4 rounded-lg border mb-6">
                        <h3 class="text-sm font-bold text-gray-700 mb-3">Informasi Tujuan Transfer Dana</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-600">Nama Bank</label>
                                <input type="text" name="bank_name" placeholder="Contoh: Bank BCA" class="mt-1 block w-full rounded border-gray-300 text-xs">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600">Nama Pemilik Rekening</label>
                                <input type="text" name="bank_account_name" placeholder="Contoh: Lily Maharani" class="mt-1 block w-full rounded border-gray-300 text-xs">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600">Nomor Rekening</label>
                                <input type="text" name="bank_account_number" placeholder="Contoh: 1234567890" class="mt-1 block w-full rounded border-gray-300 text-xs">
                            </div>
                        </div>
                    </div>

                    <!-- Pilihan Multi-Approval (Orang yang Mengetahui) -->
<!-- Pilihan Multi-Approval (Hanya Memunculkan Approver) -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Orang yang Mengetahui / Menyetujui (Bisa lebih dari 1)</label>
                        <p class="text-xs text-gray-500 mb-2">Centang semua manager/atasan yang wajib memverifikasi dokumen ini.</p>
                        <div class="grid grid-cols-2 gap-2 bg-gray-50 p-3 rounded border">

                            <!-- PERBAIKAN BARIS INI: Ditambahkan filter role Approver -->
                            @forelse(\App\Models\User::where('id', '!=', auth()->id())->where('role', 'Approver')->get() as $user)
                                <label class="inline-flex items-center text-sm bg-white p-2 border rounded shadow-sm cursor-pointer hover:bg-gray-100">
                                    <input type="checkbox" name="approvers[]" value="{{ $user->id }}" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                    <span class="ml-2 text-gray-700 font-medium">{{ $user->name }} ({{ $user->role }})</span>
                                </label>
                            @empty
                                <p class="text-xs text-gray-500 col-span-2 py-2">Belum ada user dengan role Approver di database. Silakan buat atau ubah role user menjadi Approver terlebih dahulu melalui User Management.</p>
                            @endforelse

                        </div>
                    </div>


                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700">Deskripsi / Catatan Tambahan</label>
                        <textarea name="description" rows="3" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Persiapan pengiriman barang, mohon segera ditinjau..."></textarea>
                    </div>

                    <div class="flex justify-end gap-2 border-t pt-4">
                        <a href="{{ route('purchasing.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-sm font-medium hover:bg-gray-300 transition">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700 shadow-sm transition">Kirim Pengajuan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script Tambah Baris Dinamis -->
    <script>
        let rowCount = 1;
        function addRow() {
            // Target langsung ke ID table-body agar baris baru masuk dengan benar
            const tbody = document.getElementById('table-body');
            const newRow = document.createElement('tr');
            newRow.className = 'item-row border-t';
            newRow.innerHTML = `
                <td class="p-2"><input type="text" name="items[${rowCount}][name]" required placeholder="Nama Barang/Jasa" class="w-full rounded border-gray-300 text-sm"></td>
                <td class="p-2 w-20"><input type="number" name="items[${rowCount}][qty]" required value="1" min="1" oninput="calculateTotal(this)" class="w-full rounded border-gray-300 text-sm qty-input"></td>
                <td class="p-2 w-24"><input type="text" name="items[${rowCount}][unit]" required value="Unit" class="w-full rounded border-gray-300 text-sm"></td>
                <td class="p-2 w-36"><input type="number" name="items[${rowCount}][price]" required placeholder="Harga" oninput="calculateTotal(this)" class="w-full rounded border-gray-300 text-sm price-input"></td>
                <td class="p-2 w-40"><input type="text" readonly placeholder="Rp 0" class="w-full rounded border-gray-200 bg-gray-50 text-sm font-bold text-gray-700 total-input"></td>
            `;
            tbody.appendChild(newRow);
            rowCount++;
        }

        function calculateTotal(element) {
            // Cari baris (row) tempat input tersebut berada
            const row = element.closest('.item-row');

            // Ambil nilai Qty dan Harga Satuan
            const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
            const price = parseFloat(row.querySelector('.price-input').value) || 0;

            // Hitung perkaliannya
            const total = qty * price;

            // Tampilkan hasilnya ke kolom total harga dengan format Rupiah yang rapi
            row.querySelector('.total-input').value = 'Rp ' + total.toLocaleString('id-ID');
        }

        function updateUserMeta(selectElement) {
            const selectedOption = selectElement.options[selectElement.selectedIndex];
            const company = selectedOption.getAttribute('data-company') || '-';
            const dept = selectedOption.getAttribute('data-dept') || '-';

            document.getElementById('admin_company_view').value = company;
            document.getElementById('admin_dept_view').value = dept;
        }

    </script>
</x-app-layout>
