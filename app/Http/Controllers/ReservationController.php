<?php

namespace App\Http\Controllers;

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

        if ($request->filled('date')) {
            $query->whereDate('reservation_date', $request->date);
        }

        $filter = $request->get('filter', 'upcoming');
        if ($filter === 'today') {
            $query->today();
        } elseif ($filter === 'upcoming') {
            $query->where('reservation_date', '>=', now())
                  ->where('status', '!=', 'cancelled');
        }

        $reservations = $query->orderBy('reservation_date', 'asc')->paginate(12)->withQueryString();
        $statuses     = Reservation::getStatuses();

        return view('reservations.index', compact('reservations', 'statuses'));
    }

    public function create()
    {
        $statuses = Reservation::getStatuses();
        return view('reservations.create', compact('statuses'));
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
            'reservation_date.required' => 'La fecha de reserva es obligatoria.',
            'reservation_date.after'    => 'La fecha de reserva debe ser futura.',
            'people_count.required'     => 'La cantidad de personas es obligatoria.',
            'people_count.min'          => 'Debe haber al menos 1 persona.',
            'people_count.max'          => 'El máximo permitido es 50 personas.',
        ]);

        $validated['created_by'] = Auth::id();
        $reservation = Reservation::create($validated);

        return redirect()->route('reservations.index')
            ->with('success', 'Reserva para "' . $reservation->client_name . '" registrada correctamente.');
    }

    public function show(Reservation $reservation)
    {
        return view('reservations.show', compact('reservation'));
    }

    public function edit(Reservation $reservation)
    {
        $statuses = Reservation::getStatuses();
        return view('reservations.edit', compact('reservation', 'statuses'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'client_name'      => 'required|string|max:100',
            'client_phone'     => 'nullable|string|max:20',
            'client_email'     => 'nullable|email|max:100',
            'reservation_date' => 'required|date',
            'people_count'     => 'required|integer|min:1|max:50',
            'table_number'     => 'nullable|string|max:10',
            'status'           => 'required|in:pending,confirmed,cancelled,completed',
            'notes'            => 'nullable|string|max:500',
        ]);

        $reservation->update($validated);

        return redirect()->route('reservations.index')
            ->with('success', 'Reserva actualizada correctamente.');
    }

    public function destroy(Reservation $reservation)
    {
        $name = $reservation->client_name;
        $reservation->delete();

        return redirect()->route('reservations.index')
            ->with('success', 'Reserva de "' . $name . '" eliminada.');
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $request->validate(['status' => 'required|in:pending,confirmed,cancelled,completed']);
        $reservation->update(['status' => $request->status]);

        return back()->with('success', 'Estado de reserva actualizado.');
    }
}
