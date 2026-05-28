<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomTypeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::withCount('rooms')->latest()->paginate(15);

        return view('admin.room-types.index', compact('roomTypes'));
    }

    public function create()
    {
        return view('admin.room-types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:room_types,name',
            'description' => 'nullable|string|max:1000',
        ]);

        RoomType::create($validated);

        return redirect()->route('admin.room-types.index')
            ->with('success', "Jenis ruangan \"{$validated['name']}\" berhasil ditambahkan.");
    }

    public function edit(RoomType $roomType)
    {
        return view('admin.room-types.edit', compact('roomType'));
    }

    public function update(Request $request, RoomType $roomType)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255', Rule::unique('room_types', 'name')->ignore($roomType->id)],
            'description' => 'nullable|string|max:1000',
        ]);

        $roomType->update($validated);

        return redirect()->route('admin.room-types.index')
            ->with('success', "Jenis ruangan \"{$roomType->name}\" berhasil diperbarui.");
    }

    public function destroy(RoomType $roomType)
    {
        $roomCount = $roomType->rooms()->count();

        if ($roomCount > 0) {
            return back()->with(
                'error',
                "Jenis ruangan \"{$roomType->name}\" tidak dapat dihapus karena masih memiliki {$roomCount} ruangan."
            );
        }

        $name = $roomType->name;
        $roomType->delete();

        return redirect()->route('admin.room-types.index')
            ->with('success', "Jenis ruangan \"{$name}\" berhasil dihapus.");
    }
}
