<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::with(['roomType', 'facilities'])->latest();

        if ($request->filled('room_type_id')) {
            $query->where('room_type_id', $request->room_type_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === '1');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $rooms     = $query->paginate(15)->withQueryString();
        $roomTypes = RoomType::orderBy('name')->get();

        return view('admin.rooms.index', compact('rooms', 'roomTypes'));
    }

    public function create()
    {
        $roomTypes  = RoomType::orderBy('name')->get();
        $facilities = Facility::where('is_active', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        return view('admin.rooms.create', compact('roomTypes', 'facilities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_type_id'   => 'required|exists:room_types,id',
            'name'           => 'required|string|max:255',
            'code'           => 'required|string|max:50|unique:rooms,code',
            'capacity'       => 'required|integer|min:1',
            'location'       => 'required|string|max:255',
            'description'    => 'nullable|string|max:2000',
            'is_active'      => 'boolean',
            'facility_ids'   => 'nullable|array',
            'facility_ids.*' => 'exists:facilities,id',
        ]);

        $room = Room::create([
            'room_type_id' => $validated['room_type_id'],
            'name'         => $validated['name'],
            'code'         => $validated['code'],
            'capacity'     => $validated['capacity'],
            'location'     => $validated['location'],
            'description'  => $validated['description'] ?? null,
            'is_active'    => $request->boolean('is_active', true),
        ]);

        $room->facilities()->sync($request->input('facility_ids', []));

        return redirect()->route('admin.rooms.index')
            ->with('success', "Ruangan \"{$room->name}\" berhasil ditambahkan.");
    }

    public function edit(Room $room)
    {
        $roomTypes         = RoomType::orderBy('name')->get();
        $facilities        = Facility::where('is_active', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category');
        $selectedFacilities = $room->facilities->pluck('id')->toArray();

        return view('admin.rooms.edit', compact('room', 'roomTypes', 'facilities', 'selectedFacilities'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'room_type_id'   => 'required|exists:room_types,id',
            'name'           => 'required|string|max:255',
            'code'           => ['required', 'string', 'max:50', Rule::unique('rooms', 'code')->ignore($room->id)],
            'capacity'       => 'required|integer|min:1',
            'location'       => 'required|string|max:255',
            'description'    => 'nullable|string|max:2000',
            'is_active'      => 'boolean',
            'facility_ids'   => 'nullable|array',
            'facility_ids.*' => 'exists:facilities,id',
        ]);

        $room->update([
            'room_type_id' => $validated['room_type_id'],
            'name'         => $validated['name'],
            'code'         => $validated['code'],
            'capacity'     => $validated['capacity'],
            'location'     => $validated['location'],
            'description'  => $validated['description'] ?? null,
            'is_active'    => $request->boolean('is_active'),
        ]);

        $room->facilities()->sync($request->input('facility_ids', []));

        return redirect()->route('admin.rooms.index')
            ->with('success', "Ruangan \"{$room->name}\" berhasil diperbarui.");
    }

    public function toggleStatus(Room $room)
    {
        $room->update(['is_active' => ! $room->is_active]);

        $label = $room->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Ruangan \"{$room->name}\" berhasil {$label}.");
    }

    public function destroy(Room $room)
    {
        $bookingCount = $room->bookings()->count();

        if ($bookingCount > 0) {
            return back()->with(
                'error',
                "Ruangan \"{$room->name}\" tidak dapat dihapus karena memiliki {$bookingCount} data peminjaman."
            );
        }

        $name = $room->name;
        $room->facilities()->detach();
        $room->delete();

        return redirect()->route('admin.rooms.index')
            ->with('success', "Ruangan \"{$name}\" berhasil dihapus.");
    }
}
