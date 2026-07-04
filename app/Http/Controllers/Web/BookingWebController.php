<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;

class BookingWebController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'guest_name' => ['nullable', 'string', 'max:255'],
            'phone'      => ['nullable', 'string', 'max:30'],
            'check_in'   => ['required', 'date'],
            'check_out'  => ['required', 'date', 'after:check_in'],
            'guests'     => ['required', 'integer', 'min:1'],
            'villa_type' => ['required', 'string', 'max:255'],
        ]);

        $guestName = isset($data['guest_name']) ? trim($data['guest_name']) : '';
        $phone = isset($data['phone']) ? trim($data['phone']) : '';
        $data['guest_name'] = $guestName !== '' ? $guestName : 'Guest';
        $data['phone'] = $phone !== '' ? $phone : '081234567890';

        $overlap = Booking::where('villa_type', $data['villa_type'])
            ->where('check_in', '<', $data['check_out'])
            ->where('check_out', '>', $data['check_in'])
            ->exists();

        if ($overlap) {
            return back()
                ->withInput()
                ->with('toast_msg', 'Villa already booked at this date')
                ->with('toast_type', 'error');
        }

        $data['booking_code'] = 'NU' . random_int(100000000, 999999999);

        $booking = Booking::create($data);

        return redirect()
            ->route('booking.detail', $booking->id)
            ->with('toast_msg', 'Booking created successfully')
            ->with('toast_type', 'success');
    }
}
