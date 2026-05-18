<?php

namespace App\Http\Controllers;

use App\Models\PropertyReservation;
use App\Models\PropertyInquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SellerController extends Controller
{
    public function reservations(Request $request)
    {
        $reservations = PropertyReservation::whereHas('property', function ($query) use ($request) {
            $query->where('seller_id', $request->user()->id);
        })->with(['property', 'buyer:id,name,email'])->get();

        return response()->json($reservations);
    }

    public function approveReservation(Request $request, $id)
    {
        $reservation = PropertyReservation::with('property')->findOrFail($id);
        Gate::authorize('modify', $reservation->property);

        if ($reservation->property->status === 'Sold') {
            return response()->json(['message' => 'Property is already sold'], 400);
        }

        // Check if there's already an approved reservation
        $hasApproved = $reservation->property->reservations()->where('status', 'Approved')->exists();
        if ($hasApproved && $reservation->status !== 'Approved') {
            return response()->json(['message' => 'Property already has an approved reservation'], 400);
        }

        $reservation->update(['status' => 'Approved']);
        $reservation->property->update(['status' => 'Reserved']);

        return response()->json(['message' => 'Reservation approved', 'reservation' => $reservation]);
    }

    public function rejectReservation(Request $request, $id)
    {
        $reservation = PropertyReservation::with('property')->findOrFail($id);
        Gate::authorize('modify', $reservation->property);

        $reservation->update(['status' => 'Rejected']);

        // Revert property status to Available if no other approved reservations exist
        if (!$reservation->property->reservations()->where('status', 'Approved')->exists()) {
             $reservation->property->update(['status' => 'Available']);
        }

        return response()->json(['message' => 'Reservation rejected', 'reservation' => $reservation]);
    }

    public function inquiries(Request $request)
    {
        $inquiries = PropertyInquiry::whereHas('property', function ($query) use ($request) {
            $query->where('seller_id', $request->user()->id);
        })->with(['property', 'buyer:id,name,email'])->get();

        return response()->json($inquiries);
    }
}