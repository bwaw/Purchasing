<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Notifikasi Pesan -->
            @if(session('success'))
                <div class="mb-4 p-4 text-sm text-green-800 rounded-lg bg-green-50 border border-green-200">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-200">{{ session('error') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">User Management & Hak Akses</h2>
                        <p class="text-xs text-gray-500">Atur profil, divisi perusahaan, dan status keaktifan hak akses pengguna.</p>
                    </div>
                    <!-- Tombol Add User Membuka Modal -->
                    <button data-modal-target="addUserModal" data-modal-toggle="addUserModal" class="px-4 py-2 bg-blue-600 text-white rounded-md text-xs font-semibold uppercase tracking-wider hover:bg-blue-700 shadow transition">
                        + Tambah Karyawan
                    </button>
                </div>

                <div class="relative overflow-x-auto shadow-sm sm:rounded-lg border">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                            <tr>
                                <th class="px-6 py-3">Nama Karyawan</th>
                                <th class="px-6 py-3">Email</th>
                                <th class="px-6 py-3">Perusahaan & Dept</th>
                                <th class="px-6 py-3">Role</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @foreach($users as $user)
                                <tr class="hover:bg-gray-50 {{ !$user->is_active ? 'bg-gray-50/50' : '' }}">
                                    <td class="px-6 py-4 font-semibold text-gray-900">{{ $user->name }}</td>
                                    <td class="px-6 py-4 text-xs font-mono">{{ $user->email }}</td>
                                    <td class="px-6 py-4">
                                        <div class="text-xs font-medium text-gray-900">{{ $user->company->name ?? '-' }}</div>
                                        <div class="text-[10px] text-gray-500 font-bold uppercase tracking-wider">{{ $user->department->name ?? '-' }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-0.5 text-[10px] font-bold rounded-full {{ $user->role === 'Admin' ? 'bg-red-100 text-red-800' : ($user->role === 'Manager' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                                            {{ $user->role }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-0.5 text-[10px] font-bold rounded-full {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $user->is_active ? 'AKTIF' : 'NON-AKTIF' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 flex justify-center gap-2">
                                        <!-- Tombol Edit Modal -->
                                        <button data-modal-target="editUserModal-{{ $user->id }}" data-modal-toggle="editUserModal-{{ $user->id }}" class="px-2.5 py-1 text-xs font-medium text-blue-600 bg-blue-50 border border-blue-200 rounded hover:bg-blue-100">
                                            Edit
                                        </button>

                                        <!-- Tombol Ubah Keaktifan (Ganti Hapus) -->
                                        <form action="{{ route('users.toggle', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengubah status keaktifan user ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-2.5 py-1 text-xs font-medium border rounded transition {{ $user->is_active ? 'text-amber-600 bg-amber-50 border-amber-200 hover:bg-amber-100' : 'text-emerald-600 bg-emerald-50 border-emerald-200 hover:bg-emerald-100' }}">
                                                {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- ====== MODAL EDIT USER ====== -->
                                <div id="editUserModal-{{ $user->id }}" tabindex="-1" aria-hidden="true" class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
                                    <div class="relative w-full max-w-md max-h-full">
                                        <div class="relative bg-white rounded-xl shadow border p-6">
                                            <h3 class="text-base font-bold text-gray-900 mb-4 border-b pb-2">Edit Data Karyawan</h3>
                                            <form action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-4">
                                                @csrf
                                                @method('PUT')
                                                <div>
                                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Lengkap</label>
                                                    <input type="text" name="name" value="{{ $user->name }}" required class="w-full rounded border-gray-300 text-xs">
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Email</label>
                                                    <input type="email" name="email" value="{{ $user->email }}" required class="w-full rounded border-gray-300 text-xs">
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Perusahaan Pemilik</label>
                                                    <select name="company_id" required class="w-full rounded border-gray-300 text-xs">
                                                        @foreach($companies as $c)
                                                            <option value="{{ $c->id }}" {{ $user->company_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Departemen / Unit</label>
                                                    <select name="department_id" required class="w-full rounded border-gray-300 text-xs">
                                                        @foreach($departments as $d)
                                                            <option value="{{ $d->id }}" {{ $user->department_id == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Hak Akses (Role)</label>
                                                    <select name="role" required class="w-full rounded border-gray-300 text-xs">
                                                        <option value="Requestor" {{ $user->role === 'Requestor' ? 'selected' : '' }}>Requestor</option>
                                                        <option value="Approver" {{ $user->role === 'Approver' ? 'selected' : '' }}>Approver</option>
                                                        <option value="Finance" {{ $user->role === 'Finance' ? 'selected' : '' }}>Finance</option>
                                                        <option value="Admin" {{ $user->role === 'Admin' ? 'selected' : '' }}>Admin</option>
                                                    </select>
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Kata Sandi Baru (Kosongkan jika tidak diubah)</label>
                                                    <input type="password" name="password" placeholder="••••••••" class="w-full rounded border-gray-300 text-xs">
                                                </div>
                                                <div class="flex justify-end gap-2 border-t pt-3 mt-4">
                                                    <button type="button" data-modal-hide="editUserModal-{{ $user->id }}" class="px-3 py-1.5 bg-gray-100 text-gray-700 rounded text-xs">Batal</button>
                                                    <button type="submit" class="px-3 py-1.5 bg-blue-600 text-white rounded text-xs shadow">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ====== MODAL ADD USER ====== -->
    <div id="addUserModal" tabindex="-1" aria-hidden="true" class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative w-full max-w-md max-h-full">
            <div class="relative bg-white rounded-xl shadow border p-6">
                <h3 class="text-base font-bold text-gray-900 mb-4 border-b pb-2">Daftarkan Karyawan Baru</h3>
                <!-- Masukkan kode ini tepat di bawah tag <h3>Daftarkan Karyawan Baru</h3> -->
                @if ($errors->any())
                    <div class="p-3 mb-4 text-xs text-red-800 rounded-lg bg-red-50 border border-red-200">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Nama Lengkap</label>
                        <input type="text" name="name" required placeholder="Nama Lengkap" class="w-full rounded border-gray-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Email Perusahaan</label>
                        <input type="email" name="email" required placeholder="contoh@ags.com" class="w-full rounded border-gray-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Perusahaan</label>
                        <select name="company_id" required class="w-full rounded border-gray-300 text-xs">
                            <option value="">-- Pilih Perusahaan --</option>
                            @foreach($companies as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Departemen / Unit</label>
                        <select name="department_id" required class="w-full rounded border-gray-300 text-xs">
                            <option value="">-- Pilih Departemen --</option>
                            @foreach($departments as $d)
                                <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Hak Akses (Role)</label>
                        <select name="role" required class="w-full rounded border-gray-300 text-xs">
                            <option value="Requestor">Requestor</option>
                            <option value="Approver">Approver</option>
                            <option value="Finance">Finance</option>
                            <option value="Admin">Admin</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Kata Sandi Awal</label>
                        <input type="password" name="password" required placeholder="••••••••" class="w-full rounded border-gray-300 text-xs">
                    </div>
                    <div class="flex justify-end gap-2 border-t pt-3 mt-4">
                        <button type="button" data-modal-hide="addUserModal" class="px-3 py-1.5 bg-gray-100 text-gray-700 rounded text-xs">Batal</button>
                        <button type="submit" class="px-3 py-1.5 bg-blue-600 text-white rounded text-xs shadow">Daftarkan Karyawan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
