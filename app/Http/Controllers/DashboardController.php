<?php

namespace App\Http\Controllers;

use App\Models\AnimalType;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->user()->role?->name;

        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'pengguna' => redirect()->route('pengguna.dashboard'),
            'keeper' => redirect()->route('keeper.dashboard'),
            default => abort(403),
        };
    }

    public function admin()
    {
        return view('dashboard.admin', [
            'pendingCount' => Booking::where('status', Booking::STATUS_PENDING)->count(),
            'confirmedCount' => Booking::where('status', Booking::STATUS_CONFIRMED)->count(),
            'roomCount' => Room::where('status', '!=', 'maintenance')->count(),
            'animalTypeCount' => AnimalType::count(),
            'recentBookings' => Booking::with(['user', 'room'])->latest()->limit(6)->get(),
        ]);
    }

    public function pengguna()
    {
        $user = request()->user();
        return view('dashboard.pengguna', [
            'bookingCount' => $user->bookings()->count(),
            'pendingCount' => $user->bookings()->where('status', Booking::STATUS_PENDING)->count(),
            'recentBookings' => $user->bookings()->with('room')->latest()->limit(5)->get(),
        ]);
    }

    public function keeper()
    {
        $today = now('Asia/Jakarta')->toDateString();
        $confirmed = Booking::where('status', Booking::STATUS_CONFIRMED)
            ->whereDate('end_date', '>', $today);

        $activeBookings = Booking::with(['user', 'room', 'details.carePackage.animalType'])
            ->where(function ($query) use ($today) {
                $query->where('status', Booking::STATUS_CHECKED_IN)
                    ->orWhere(function ($query) use ($today) {
                        $query->where('status', Booking::STATUS_CONFIRMED)
                            ->whereDate('end_date', '>', $today);
                    });
            })
            ->orderBy('end_date')->orderBy('start_date')->orderBy('id')->paginate(6);

        return view('dashboard.keeper', [
            'confirmedCount' => $confirmed->count(),
            'checkedInCount' => Booking::where('status', Booking::STATUS_CHECKED_IN)->count(),
            'activeBookings' => $activeBookings,
            'today' => $today,
        ]);
    }
}
