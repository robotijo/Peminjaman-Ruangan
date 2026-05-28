<x-admin-layout title="Edit User">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Kembali</a>
            <h1 class="mt-2 text-xl font-semibold text-gray-800">Edit User</h1>
            <p class="mt-1 text-sm text-gray-500">{{ $user->email }}</p>
        </div>

        @if (session('success'))
            <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-800 text-sm rounded-lg">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-800 text-sm rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        {{-- Data Utama --}}
        <div class="bg-white border border-gray-200 rounded-lg p-6 mb-4">
            <h2 class="text-sm font-semibold text-gray-700 mb-4">Data Pengguna</h2>

            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')

                {{-- Nama Lengkap --}}
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                           class="w-full border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                                  {{ $errors->has('name') ? 'border-red-400' : 'border-gray-300' }}">
                    @error('name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                           class="w-full border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                                  {{ $errors->has('email') ? 'border-red-400' : 'border-gray-300' }}">
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Unit/Divisi --}}
                <div class="mb-4">
                    <label for="unit" class="block text-sm font-medium text-gray-700 mb-1">
                        Unit/Divisi <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="unit" name="unit" value="{{ old('unit', $user->unit) }}"
                           class="w-full border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                                  {{ $errors->has('unit') ? 'border-red-400' : 'border-gray-300' }}">
                    @error('unit')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- No. Telepon --}}
                <div class="mb-4">
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                        No. Telepon <span class="text-gray-400 text-xs">(opsional)</span>
                    </label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                           class="w-full border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                                  {{ $errors->has('phone') ? 'border-red-400' : 'border-gray-300' }}">
                    @error('phone')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Role --}}
                <div class="mb-4">
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-1">
                        Role <span class="text-red-500">*</span>
                    </label>
                    <select id="role" name="role"
                            class="w-full border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                                   {{ $errors->has('role') ? 'border-red-400' : 'border-gray-300' }}">
                        @foreach ($roles as $role)
                            <option value="{{ $role->name }}"
                                {{ old('role', $user->roles->first()?->name) === $role->name ? 'selected' : '' }}>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('role')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status Akun</label>
                    <label class="inline-flex items-center gap-3 cursor-pointer">
                        <div class="relative">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1"
                                   class="sr-only peer"
                                   {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                                   id="toggle_status">
                            <div class="w-10 h-6 bg-gray-200 peer-checked:bg-green-500 rounded-full transition peer-focus:ring-2 peer-focus:ring-green-300"></div>
                            <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow transition peer-checked:translate-x-4"></div>
                        </div>
                        <span class="text-sm text-gray-600" id="status_label">
                            {{ old('is_active', $user->is_active) ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </label>
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-5 py-2 rounded-md transition">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.users.index') }}"
                       class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                </div>
            </form>
        </div>

        {{-- Ganti Password --}}
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <h2 class="text-sm font-semibold text-gray-700 mb-1">Ganti Password</h2>
            <p class="text-xs text-gray-400 mb-4">Kosongkan jika tidak ingin mengubah password.</p>

            <form method="POST" action="{{ route('admin.users.update-password', $user) }}">
                @csrf
                @method('PATCH')

                <div class="mb-4">
                    <label for="new_password" class="block text-sm font-medium text-gray-700 mb-1">
                        Password Baru <span class="text-red-500">*</span>
                    </label>
                    <input type="password" id="new_password" name="password"
                           class="w-full border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                                  {{ $errors->has('password') ? 'border-red-400' : 'border-gray-300' }}">
                    <p class="mt-1 text-xs text-gray-400">Minimal 8 karakter</p>
                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
                        Konfirmasi Password Baru <span class="text-red-500">*</span>
                    </label>
                    <input type="password" id="new_password_confirmation" name="password_confirmation"
                           class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <button type="submit"
                        class="bg-gray-800 hover:bg-gray-900 text-white text-sm font-medium px-5 py-2 rounded-md transition">
                    Perbarui Password
                </button>
            </form>
        </div>
    </div>

    <script>
        const toggle = document.getElementById('toggle_status');
        const label  = document.getElementById('status_label');
        if (toggle) {
            toggle.addEventListener('change', () => {
                label.textContent = toggle.checked ? 'Aktif' : 'Nonaktif';
            });
        }
    </script>
</x-admin-layout>
