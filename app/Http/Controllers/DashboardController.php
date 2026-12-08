<?php

namespace App\Http\Controllers;

use App\Models\AnimalType;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        if ($user->hasRole('admin')) {
            return view('dashboard.index', [
                'pendingCount' => Booking::where('status', Booking::STATUS_PENDING)->count(),
                'confirmedCount' => Booking::where('status', Booking::STATUS_CONFIRMED)->count(),
                'roomCount' => Room::where('is_active', true)->count(),
                'animalTypeCount' => AnimalType::count(),
                'recentBookings' => Booking::with(['customer', 'pet.animalType', 'room'])->latest()->limit(6)->get(),
            ]);
        }
        if ($user->hasRole('keeper')) {
            $activeBookings = Booking::with(['customer', 'pet.animalType', 'room'])
                ->where('status', Booking::STATUS_CONFIRMED)->whereDate('check_out', '>=', today())
                ->orderBy('check_in')->limit(6)->get();
            return view('dashboard.index', [
                'activeCount' => Booking::where('status', Booking::STATUS_CONFIRMED)->whereDate('check_out', '>=', today())->count(),
                'todayCount' => Booking::where('status', Booking::STATUS_CONFIRMED)->whereDate('check_in', today())->count(),
                'activeBookings' => $activeBookings,
            ]);
        }
        return view('dashboard.index', [
            'petCount' => $user->pets()->count(),
            'bookingCount' => $user->bookings()->count(),
            'pendingCount' => $user->bookings()->where('status', Booking::STATUS_PENDING)->count(),
            'recentBookings' => $user->bookings()->with(['pet.animalType', 'room'])->latest()->limit(5)->get(),
        ]);
    }
}
