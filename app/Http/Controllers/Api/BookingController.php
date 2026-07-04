<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Http\Exceptions\HttpResponseException;

class BookingController extends Controller
{
    public function index()
    {
        return response()->json(Booking::latest()->get(), 200);
    }

    public function store(Request $request)
    {
        $data = $this->validateStore($request);

        if ($this->isOverlapping($data['villa_type'], $data['check_in'], $data['check_out'])) {
            throw new HttpResponseException(
                response()->json(['message' => 'Tanggal bentrok untuk villa type yang sama.'], 422)
            );
        }

        $data['booking_code'] = $this->generateCode();

        $booking = Booking::create($data);
        return response()->json($booking, 201);
    }

    public function show(Booking $booking)
    {
        return response()->json($booking, 200);
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $this->validateUpdate($request);

        if (empty($data)) {
            throw new HttpResponseException(
                response()->json(['message' => 'Tidak ada field yang dikirim untuk diupdate.'], 422)
            );
        }

        $villaType = $data['villa_type'] ?? $booking->villa_type;
        $checkIn   = $data['check_in']   ?? $booking->check_in;
        $checkOut  = $data['check_out']  ?? $booking->check_out;

        if (isset($data['check_in']) && !isset($data['check_out'])) {
            if ((string) $checkIn >= (string) $checkOut) {
                throw new HttpResponseException(
                    response()->json(['message' => 'Check-out harus setelah check-in.'], 422)
                );
            }
        }

        if (isset($data['check_out']) && !isset($data['check_in'])) {
            if ((string) $checkOut <= (string) $checkIn) {
                throw new HttpResponseException(
                    response()->json(['message' => 'Check-out harus setelah check-in.'], 422)
                );
            }
        }

        if (isset($data['check_in']) || isset($data['check_out']) || isset($data['villa_type'])) {
            if ($this->isOverlapping($villaType, $checkIn, $checkOut, $booking->id)) {
                throw new HttpResponseException(
                    response()->json(['message' => 'Tanggal bentrok untuk villa type yang sama.'], 422)
                );
            }
        }

        $booking->update($data);

        return response()->json([
            'message' => 'Booking updated successfully',
            'data' => $booking
        ], 200);
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();

        return response()->json([
            'message' => 'Booking deleted successfully'
        ], 200);
    }

    private function validateStore(Request $request): array
    {
        return $request->validate([
            'guest_name' => ['required', 'string', 'max:255'],
            'phone'      => ['required', 'string', 'max:30'],
            'check_in'   => ['required', 'date'],
            'check_out'  => ['required', 'date', 'after:check_in'],
            'guests'     => ['required', 'integer', 'min:1'],
            'villa_type' => ['required', 'string', 'max:255'],
        ]);
    }

    private function validateUpdate(Request $request): array
    {
        return $request->validate([
            'guest_name' => ['sometimes', 'required', 'string', 'max:255'],
            'phone'      => ['sometimes', 'required', 'string', 'max:30'],
            'check_in'   => ['sometimes', 'required', 'date'],
            'check_out'  => ['sometimes', 'required', 'date'],
            'guests'     => ['sometimes', 'required', 'integer', 'min:1'],
            'villa_type' => ['sometimes', 'required', 'string', 'max:255'],
        ]);
    }

    private function isOverlapping(string $villaType, $checkIn, $checkOut, ?int $ignoreId = null): bool
    {
        $q = Booking::where('villa_type', $villaType)
            ->where('check_in', '<', $checkOut)
            ->where('check_out', '>', $checkIn);

        if ($ignoreId !== null) {
            $q->where('id', '!=', $ignoreId);
        }

        return $q->exists();
    }

    private function generateCode(): string
    {
        return 'NU' . random_int(100000000, 999999999);
    }
}