<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = $request->user()->bookings()->with(['pet.animalType', 'room'])->latest()->paginate(10);
        return view('bookings.index', compact('bookings'));
    }

    public function create(Request $request): View
    {
        return view('bookings.create', ['pets' => $request->user()->pets()->with('animalType')->orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $attributes = $request->validate([
            'pet_id' => ['required', 'integer', Rule::exists('pets', 'id')->where('user_id', $request->user()->id)],
            'check_in' => ['required', 'date', 'after_or_equal:today'], 'check_out' => ['required', 'date', 'after:check_in'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
        $booking = $request->user()->bookings()->create($attributes);
        return redirect()->route('bookings.show', $booking)->with('success', 'Permintaan penitipan terkirim dan menunggu konfirmasi admin.');
    }

    public function show(Request $request, Booking $booking): View
    {
        $booking = $request->user()->bookings()->with(['pet.animalType', 'room', 'reviewer'])->findOrFail($booking->id);
        return view('bookings.show', compact('booking'));
    }
}
