import 'package:flutter/material.dart';
import '../models/inventory_item.dart';
import '../services/api_service.dart';

class InventoryListScreen extends StatefulWidget {
  const InventoryListScreen({super.key});

  @override
  State<InventoryListScreen> createState() => _InventoryListScreenState();
}

class _InventoryListScreenState extends State<InventoryListScreen> {
  final _api = ApiService();
  List<InventoryItem> _items = [];
  bool _loading = true;
  String? _error;
  String _search = '';
  String? _selectedCategory;

  @override
  void initState() {
    super.initState();
    _loadInventory();
  }

  Future<void> _loadInventory() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      await _api.loadToken();
      final items = await _api.getInventory(
        search: _search.isNotEmpty ? _search : null,
        category: _selectedCategory,
      );
      setState(() {
        _items = items;
        _loading = false;
      });
    } catch (e) {
      setState(() {
        _error = 'Error al cargar inventario';
        _loading = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text('Inventario'),
        backgroundColor: Colors.blue[800],
        foregroundColor: Colors.white,
      ),
      body: Column(
        children: [
          Padding(
            padding: const EdgeInsets.all(12),
            child: TextField(
              decoration: InputDecoration(
                hintText: 'Buscar producto...',
                prefixIcon: const Icon(Icons.search),
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(12),
                ),
                suffixIcon: _search.isNotEmpty
                    ? IconButton(
                        icon: const Icon(Icons.clear),
                        onPressed: () {
                          _search = '';
                          _loadInventory();
                        },
                      )
                    : null,
              ),
              onChanged: (v) {
                _search = v;
                _loadInventory();
              },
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
                      onPressed: _loadInventory,
                      child: const Text('Reintentar'),
                    ),
                  ],
                ),
              ),
            )
          else
            Expanded(
              child: _items.isEmpty
                  ? const Center(child: Text('No hay productos'))
                  : RefreshIndicator(
                      onRefresh: _loadInventory,
                      child: ListView.builder(
                        padding: const EdgeInsets.symmetric(horizontal: 12),
                        itemCount: _items.length,
                        itemBuilder: (_, i) {
                          final item = _items[i];
                          return Card(
                            margin: const EdgeInsets.symmetric(vertical: 4),
                            child: ListTile(
                              title: Text(item.name,
                                  style:
                                      const TextStyle(fontWeight: FontWeight.w600)),
                              subtitle: Text(
                                '${item.category}  |  ${item.quantity} ${item.unit}  |  \$${item.price.toStringAsFixed(0)}',
                              ),
                              trailing: item.isLowStock
                                  ? const Chip(
                                      label: Text('Stock bajo',
                                          style: TextStyle(
                                              fontSize: 11, color: Colors.white)),
                                      backgroundColor: Colors.red,
                                      padding: EdgeInsets.zero,
                                      materialTapTargetSize:
                                          MaterialTapTargetSize.shrinkWrap,
                                    )
                                  : null,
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
}
