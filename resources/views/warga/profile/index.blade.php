<x-app-layout>
    <div class="p-6 bg-gray-50">
        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Profil Saya</h1>
            <p class="text-gray-600">Kelola informasi profil dan keamanan akun Anda</p>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">
                <p class="font-medium">{{ session('success') }}</p>
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                <p class="font-medium">Terjadi kesalahan:</p>
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="max-w-4xl space-y-6">
            {{-- Form Profil --}}
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Informasi Profil</h2>
                </div>

                <form action="{{ route('profile.update') }}" method="POST" class="p-6 space-y-6">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- NIK --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                NIK <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="nik" maxlength="16" required
                                value="{{ old('nik', $user->profile->nik ?? '') }}"
                                class="form-input w-full" placeholder="16 digit NIK">
                        </div>

                        {{-- Nama Lengkap --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="nama" required
                                value="{{ old('nama', $user->profile->nama ?? '') }}"
                                class="form-input w-full" placeholder="Nama lengkap sesuai KTP">
                        </div>

                        {{-- Nomor WhatsApp --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Nomor WhatsApp <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="no_wa" required
                                value="{{ old('no_wa', $user->profile->no_wa ?? '') }}"
                                class="form-input w-full" placeholder="08xxxxxxxxxx">
                        </div>

                        {{-- Username --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Username <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="username" required
                                value="{{ old('username', $user->username) }}"
                                class="form-input w-full" placeholder="Username untuk login">
                        </div>
                    </div>

                    {{-- Alamat --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Alamat <span class="text-red-500">*</span>
                        </label>
                        <textarea name="alamat" required rows="3" class="form-input w-full" placeholder="Alamat lengkap">{{ old('alamat', $user->profile->alamat ?? '') }}</textarea>
                    </div>

                    {{-- Ubah Password --}}
                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Ubah Password</h3>
                        <p class="text-sm text-gray-600 mb-4">Kosongkan jika tidak ingin mengubah password</p>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Password Saat Ini</label>
                                <input type="password" name="current_password" class="form-input w-full" placeholder="Password lama">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                                <input type="password" name="new_password" class="form-input w-full" placeholder="Password baru">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
                                <input type="password" name="new_password_confirmation" class="form-input w-full" placeholder="Ulangi password baru">
                            </div>
                        </div>
                    </div>

                    {{-- Tombol --}}
                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-[#1565C0] hover:bg-[#0D47A1] text-white px-6 py-3 rounded-lg font-medium">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            {{-- Informasi Akun --}}
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Akun</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">ID Pengguna</label>
                        <p class="text-gray-900">#{{ $user->id }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Role</label>
                        <p class="text-gray-900">Warga</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status Akun</label>
                        <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full text-green-600 bg-green-50 border border-green-200">
                            Aktif
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
