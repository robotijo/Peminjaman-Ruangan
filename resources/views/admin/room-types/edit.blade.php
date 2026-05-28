<x-admin-layout title="Edit Jenis Ruangan">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.room-types.index') }}" class="text-sm text-gray-500 hover:text-gray-700">&larr; Kembali</a>
            <h1 class="mt-2 text-xl font-semibold text-gray-800">Edit Jenis Ruangan</h1>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <form method="POST" action="{{ route('admin.room-types.update', $roomType) }}">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                        Nama Jenis <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $roomType->name) }}"
                           placeholder="Contoh: Ruang Rapat, Aula, Lab Komputer"
                           class="w-full border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                                  {{ $errors->has('name') ? 'border-red-400' : 'border-gray-300' }}">
                    @error('name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                        Deskripsi <span class="text-gray-400 text-xs">(opsional)</span>
                    </label>
                    <textarea id="description" name="description" rows="4"
                              placeholder="Deskripsi singkat tentang jenis ruangan ini"
                              class="w-full border rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                                     {{ $errors->has('description') ? 'border-red-400' : 'border-gray-300' }}">{{ old('description', $roomType->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-5 py-2 rounded-md transition">
                        Perbarui
                    </button>
                    <a href="{{ route('admin.room-types.index') }}"
                       class="text-sm text-gray-500 hover:text-gray-700">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
