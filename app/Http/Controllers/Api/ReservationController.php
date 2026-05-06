<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReservationResource;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with('creator');

        if ($request->filled('search')) {
            $query->where('client_name', 'like', '%' . $request->search . '%')
                ->orWhere('client_phone', 'like', '%' . $request->search . '%')
                ->orWhere('table_number', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $filter = $request->get('filter', 'upcoming');
        if ($filter === 'today') {
            $query->today();
        } elseif ($filter === 'upcoming') {
            $query->where('reservation_date', '>=', now())
                ->where('status', '!=', 'cancelled')
                ->orderBy('reservation_date');
        }

        $reservations = $query->orderBy('reservation_date', 'asc')->paginate(20);

        return ReservationResource::collection($reservations);
    }

    public function show(Reservation $reservation)
    {
        return new ReservationResource($reservation->load('creator'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name'      => 'required|string|max:100',
            'client_phone'     => 'nullable|string|max:20',
            'client_email'     => 'nullable|email|max:100',
            'reservation_date' => 'required|date|after:now',
            'people_count'     => 'required|integer|min:1|max:50',
            'table_number'     => 'nullable|string|max:10',
            'status'           => 'required|in:pending,confirmed,cancelled,completed',
            'notes'            => 'nullable|string|max:500',
        ], [
            'client_name.required'      => 'El nombre del cliente es obligatorio.',
            'reservation_date.after'    => 'La fecha debe ser futura.',
        ]);

        $validated['created_by'] = Auth::id();
        $reservation = Reservation::create($validated);

        return new ReservationResource($reservation);
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
        ]);

        $reservation->update($validated);

        return new ReservationResource($reservation);
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();

        return response()->json(['message' => 'Reserva eliminada.']);
    }

    public function statuses()
    {
        return response()->json([
            'statuses' => Reservation::getStatuses(),
        ]);
    }
}
