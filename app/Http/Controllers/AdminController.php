<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Property;
use App\Models\PropertyReservation;
use App\Models\PropertyInquiry;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function users() {
        return response()->json(User::all());
    }

    public function updateRole(Request $request, $id) {
        $validated = $request->validate(['role' => 'required|in:admin,seller,buyer']);
        $user = User::findOrFail($id);
        $user->update(['role' => $validated['role']]);
        return response()->json(['message' => 'Role updated', 'user' => $user]);
    }

    public function properties() {
        return response()->json(Property::with('seller')->get());
    }

    public function deleteProperty($id) {
        Property::findOrFail($id)->delete();
        return response()->json(['message' => 'Property deleted by Admin']);
    }

    public function reservations() {
        return response()->json(PropertyReservation::with(['property', 'buyer'])->get());
    }

    public function inquiries() {
        return response()->json(PropertyInquiry::with(['property', 'buyer'])->get());
    }
}
