<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyReservation;
use Illuminate\Http\Request;

class BuyerController extends Controller
{
    public function reserve(Request $request, $id)
    {
        $property = Property::findOrFail($id);

        if ($property->status === 'Sold') {
            return response()->json(['message' => 'Property cannot be reserved because it is sold.'], 400);
        }

        $validated = $request->validate([
            'reservation_fee' => 'required|numeric',
            'payment_method' => 'required|in:GCash,Bank Transfer,Cash'
        ]);

        $reservation = $property->reservations()->create([
            'buyer_id' => $request->user()->id,
            'reservation_fee' => $validated['reservation_fee'],
            'payment_method' => $validated['payment_method'],
            'status' => 'Pending'
        ]);

        return response()->json(['message' => 'Reservation submitted', 'reservation' => $reservation], 201);
    }

    public function myReservations(Request $request)
    {
        $reservations = $request->user()->reservations()->with('property')->get();
        return response()->json($reservations);
    }

    public function inquire(Request $request, $id)
    {
        $property = Property::findOrFail($id);

        $validated = $request->validate(['message' => 'required|string']);

        $inquiry = $property->inquiries()->create([
            'buyer_id' => $request->user()->id,
            'message' => $validated['message']
        ]);

        return response()->json(['message' => 'Inquiry sent', 'inquiry' => $inquiry], 201);
    }

    public function myInquiries(Request $request)
    {
        $inquiries = $request->user()->inquiries()->with('property')->get();
        return response()->json($inquiries);
    }
}
