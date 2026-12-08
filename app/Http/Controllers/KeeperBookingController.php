<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\View\View;

class KeeperBookingController extends Controller
{
    public function index(): View
    {
        $bookings = Booking::with(['customer', 'pet.animalType', 'room'])->where('status', Booking::STATUS_CONFIRMED)
            ->whereDate('check_out', '>=', today())->orderBy('check_in')->paginate(12);
        return view('keeper.bookings.index', compact('bookings'));
    }
}
