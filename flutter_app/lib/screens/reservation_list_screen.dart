import 'package:flutter/material.dart';
import '../models/reservation.dart';
import '../services/api_service.dart';
import 'reservation_form_screen.dart';

class ReservationListScreen extends StatefulWidget {
  const ReservationListScreen({super.key});

  @override
  State<ReservationListScreen> createState() => _ReservationListScreenState();
}

class _ReservationListScreenState extends State<ReservationListScreen> {
  final _api = ApiService();
  List<Reservation> _reservations = [];
  bool _loading = true;
  String? _error;
  String? _statusFilter;

  @override
  void initState() {
    super.initState();
    _loadReservations();
  }

  Future<void> _loadReservations() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      await _api.loadToken();
      final reservations = await _api.getReservations(status: _statusFilter);
      setState(() {
        _reservations = reservations;
        _loading = false;
      });
    } catch (e) {
      setState(() {
        _error = 'Error al cargar reservas';
        _loading = false;
      });
    }
  }

  Color _statusColor(String status) {
    switch (status) {
      case 'pending':
        return Colors.orange;
      case 'confirmed':
        return Colors.green;
      case 'cancelled':
        return Colors.red;
      case 'completed':
        return Colors.grey;
      default:
        return Colors.grey;
    }
  }

  Future<void> _changeStatus(Reservation r, String newStatus) async {
    try {
      await _api.loadToken();
      await _api.updateReservationStatus(r.id, newStatus);
      _loadReservations();
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Error al actualizar estado')),
        );
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Reservas'),
        backgroundColor: Colors.green[800],
        foregroundColor: Colors.white,
        actions: [
          IconButton(
            icon: const Icon(Icons.add),
            onPressed: () async {
              await Navigator.of(context).push(
                MaterialPageRoute(
                  builder: (_) => const ReservationFormScreen(),
                ),
              );
              _loadReservations();
            },
          ),
        ],
      ),
      body: Column(
        children: [
          Padding(
            padding: const EdgeInsets.all(12),
            child: SingleChildScrollView(
              scrollDirection: Axis.horizontal,
              child: Row(
                children: [
                  FilterChip(
                    label: const Text('Todas'),
                    selected: _statusFilter == null,
                    onSelected: (_) {
                      setState(() => _statusFilter = null);
                      _loadReservations();
                    },
                  ),
                  const SizedBox(width: 8),
                  ...['pending', 'confirmed', 'cancelled', 'completed'].map(
                    (s) => Padding(
                      padding: const EdgeInsets.only(right: 8),
                      child: FilterChip(
                        label: Text(s),
                        selected: _statusFilter == s,
                        onSelected: (_) {
                          setState(() => _statusFilter = s);
                          _loadReservations();
                        },
                      ),
                    ),
                  ),
                ],
              ),
            ),
          ),
          if (_loading)
            const Expanded(
              child: Center(child: CircularProgressIndicator()),
            )
          else if (_error != null)
            Expanded(
              child: Center(
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    Icon(Icons.error_outline, size: 48, color: Colors.red[300]),
                    const SizedBox(height: 8),
                    Text(_error!, style: const TextStyle(fontSize: 16)),
                    const SizedBox(height: 16),
                    ElevatedButton(
                      onPressed: _loadReservations,
                      child: const Text('Reintentar'),
                    ),
                  ],
                ),
              ),
            )
          else
            Expanded(
              child: _reservations.isEmpty
                  ? const Center(child: Text('No hay reservas'))
                  : RefreshIndicator(
                      onRefresh: _loadReservations,
                      child: ListView.builder(
                        padding: const EdgeInsets.symmetric(horizontal: 12),
                        itemCount: _reservations.length,
                        itemBuilder: (_, i) {
                          final r = _reservations[i];
                          return Card(
                            margin: const EdgeInsets.symmetric(vertical: 4),
                            child: ExpansionTile(
                              leading: CircleAvatar(
                                backgroundColor: _statusColor(r.status),
                                child: Text(
                                  r.peopleCount.toString(),
                                  style: const TextStyle(color: Colors.white),
                                ),
                              ),
                              title: Text(r.clientName,
                                  style:
                                      const TextStyle(fontWeight: FontWeight.w600)),
                              subtitle: Text(
                                '${r.reservationDate.substring(0, 16)}  |  Mesa ${r.tableNumber ?? "N/A"}',
                                style: TextStyle(color: Colors.grey[600]),
                              ),
              children: [
                                Padding(
                                  padding: const EdgeInsets.symmetric(
                                      horizontal: 16, vertical: 8),
                                  child: Row(
                                    mainAxisAlignment:
                                        MainAxisAlignment.spaceEvenly,
                                    children: [
                                      _actionChip('Confirmar', Colors.green,
                                          () => _changeStatus(r, 'confirmed')),
                                      _actionChip('Cancelar', Colors.red,
                                          () => _changeStatus(r, 'cancelled')),
                                      _actionChip('Completar', Colors.grey,
                                          () => _changeStatus(r, 'completed')),
                                    ],
                                  ),
                                ),
                              ],
                            ),
                          );
                        },
                      ),
                    ),
            ),
        ],
      ),
    );
  }

  Widget _actionChip(String label, Color color, VoidCallback onTap) {
    return ActionChip(
      label: Text(label, style: TextStyle(fontSize: 11, color: color)),
      onPressed: onTap,
      side: BorderSide(color: color),
    );
  }
}
