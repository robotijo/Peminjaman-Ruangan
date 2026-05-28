<x-admin-layout title="Jenis Ruangan">
    <div class="max-w-5xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-xl font-semibold text-gray-800">Jenis Ruangan</h1>
                <p class="mt-1 text-sm text-gray-500">Kelola kategori / jenis ruangan</p>
            </div>
            <a href="{{ route('admin.room-types.create') }}"
               class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                + Tambah Jenis
            </a>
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

        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-10">No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Jenis</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Ruangan</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($roomTypes as $type)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 text-gray-500">
                                {{ ($roomTypes->currentPage() - 1) * $roomTypes->perPage() + $loop->iteration }}
                            </td>
                            <td class="px-4 py-3 font-medium text-gray-800">{{ $type->name }}</td>
                            <td class="px-4 py-3 text-gray-500 max-w-xs truncate">
                                {{ $type->description ?: '—' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('admin.rooms.index', ['room_type_id' => $type->id]) }}"
                                   class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700 hover:bg-blue-200 transition">
                                    {{ $type->rooms_count }} ruangan
                                </a>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div style="display:flex;align-items:center;justify-content:flex-end;gap:6px;">
                                    <a href="{{ route('admin.room-types.edit', $type) }}"
                                       class="btn-icon" title="Edit"
                                       style="width:30px;height:30px;">
                                        <i class="ti ti-edit" style="font-size:15px;"></i>
                                    </a>

                                    @if ($type->rooms_count === 0)
                                        <form method="POST" action="{{ route('admin.room-types.destroy', $type) }}"
                                              onsubmit="return confirm('Hapus jenis ruangan \"{{ addslashes($type->name) }}\"? Tindakan ini tidak dapat dibatalkan.')"
                                              style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn-icon btn-icon-danger" title="Hapus"
                                                    style="width:30px;height:30px;">
                                                <i class="ti ti-trash" style="font-size:15px;"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="btn-icon" title="Tidak bisa dihapus — masih ada ruangan"
                                              style="width:30px;height:30px;opacity:.35;cursor:not-allowed;">
                                            <i class="ti ti-trash" style="font-size:15px;"></i>
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-400 text-sm">
                                Belum ada jenis ruangan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if ($roomTypes->hasPages())
                <div class="px-4 py-3 border-t border-gray-100">
                    {{ $roomTypes->links() }}
                </div>
            @endif
        </div>

        <p class="mt-3 text-xs text-gray-400">
            Menampilkan {{ $roomTypes->firstItem() ?? 0 }}–{{ $roomTypes->lastItem() ?? 0 }}
            dari {{ $roomTypes->total() }} jenis ruangan
        </p>
    </div>
</x-admin-layout>
