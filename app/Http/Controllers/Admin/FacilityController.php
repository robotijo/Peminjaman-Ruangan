<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FacilityController extends Controller
{
    private const CATEGORIES = ['Kenyamanan', 'Teknologi', 'Presentasi', 'Audio', 'Furnitur', 'Lainnya'];

    public function index(Request $request)
    {
        $query = Facility::withCount('rooms');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === '1');
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $facilities = $query->latest()->paginate(15)->withQueryString();

        return view('admin.facilities.index', [
            'facilities' => $facilities,
            'categories' => self::CATEGORIES,
        ]);
    }

    public function create()
    {
        return view('admin.facilities.create', [
            'categories' => self::CATEGORIES,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255|unique:facilities,name',
            'category'  => ['nullable', 'string', 'max:100', Rule::in(self::CATEGORIES)],
            'icon'      => 'nullable|string|max:100',
            'is_active' => 'boolean',
        ]);

        Facility::create([
            'name'      => $validated['name'],
            'category'  => $validated['category'] ?? null,
            'icon'      => $validated['icon'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.facilities.index')
            ->with('success', "Fasilitas \"{$validated['name']}\" berhasil ditambahkan.");
    }

    public function edit(Facility $facility)
    {
        return view('admin.facilities.edit', [
            'facility'   => $facility,
            'categories' => self::CATEGORIES,
        ]);
    }

    public function update(Request $request, Facility $facility)
    {
        $validated = $request->validate([
            'name'      => ['required', 'string', 'max:255', Rule::unique('facilities', 'name')->ignore($facility->id)],
            'category'  => ['nullable', 'string', 'max:100', Rule::in(self::CATEGORIES)],
            'icon'      => 'nullable|string|max:100',
            'is_active' => 'boolean',
        ]);

        $facility->update([
            'name'      => $validated['name'],
            'category'  => $validated['category'] ?? null,
            'icon'      => $validated['icon'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.facilities.index')
            ->with('success', "Fasilitas \"{$facility->name}\" berhasil diperbarui.");
    }

    public function toggleStatus(Facility $facility)
    {
        $facility->update(['is_active' => ! $facility->is_active]);

        $label = $facility->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Fasilitas \"{$facility->name}\" berhasil {$label}.");
    }

    public function destroy(Facility $facility)
    {
        $roomCount = $facility->rooms()->count();

        if ($roomCount > 0) {
            return back()->with(
                'error',
                "Fasilitas \"{$facility->name}\" tidak dapat dihapus karena masih digunakan oleh {$roomCount} ruangan. " .
                "Nonaktifkan fasilitas ini jika tidak ingin ditampilkan."
            );
        }

        $name = $facility->name;
        $facility->delete();

        return redirect()->route('admin.facilities.index')
            ->with('success', "Fasilitas \"{$name}\" berhasil dihapus.");
    }
}
