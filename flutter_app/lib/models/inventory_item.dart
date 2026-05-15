class InventoryItem {
  final int id;
  final String name;
  final String? description;
  final String category;
  final double quantity;
  final String unit;
  final double price;
  final double minStock;
  final bool isLowStock;

  InventoryItem({
    required this.id,
    required this.name,
    this.description,
    required this.category,
    required this.quantity,
    required this.unit,
    required this.price,
    required this.minStock,
    required this.isLowStock,
  });

  factory InventoryItem.fromJson(Map<String, dynamic> json) {
    return InventoryItem(
      id: json['id'] as int,
      name: json['name'] as String,
      description: json['description'] as String?,
      category: json['category'] as String,
      quantity: (json['quantity'] as num).toDouble(),
      unit: json['unit'] as String,
      price: (json['price'] as num).toDouble(),
      minStock: (json['min_stock'] as num).toDouble(),
      isLowStock: json['is_low_stock'] as bool,
    );
  }
}
