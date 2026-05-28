<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $bookingStart = AppSetting::get('booking_start', '07:00');
        $bookingEnd   = AppSetting::get('booking_end',   '21:00');

        return view('admin.settings.index', compact('bookingStart', 'bookingEnd'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'booking_start' => ['required', 'date_format:H:i'],
            'booking_end'   => ['required', 'date_format:H:i'],
        ], [
            'booking_start.required'    => 'Jam buka wajib diisi.',
            'booking_start.date_format' => 'Format jam buka tidak valid.',
            'booking_end.required'      => 'Jam tutup wajib diisi.',
            'booking_end.date_format'   => 'Format jam tutup tidak valid.',
        ]);

        $start = Carbon::createFromFormat('H:i', $request->booking_start);
        $end   = Carbon::createFromFormat('H:i', $request->booking_end);

        if ($end <= $start) {
            return back()->withErrors(['booking_end' => 'Jam tutup harus lebih dari jam buka.'])->withInput();
        }

        if ($start->diffInHours($end) < 1) {
            return back()->withErrors(['booking_end' => 'Selisih jam operasional minimal 1 jam.'])->withInput();
        }

        AppSetting::set('booking_start', $request->booking_start);
        AppSetting::set('booking_end',   $request->booking_end);

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
