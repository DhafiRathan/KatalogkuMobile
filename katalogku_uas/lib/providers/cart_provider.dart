import 'package:flutter/material.dart';
import '../models/cart_item.dart';
import '../services/cart_service.dart';

class CartProvider with ChangeNotifier {
  List<CartItem> _items = [];
  bool _isLoading = false;
  final CartService _cartService = CartService();

  List<CartItem> get items => _items;
  bool get isLoading => _isLoading;

  int get itemCount => _items.length;

  double get totalAmount {
    return _items.fold(0.0, (sum, item) => sum + item.subtotal);
  }

  // Load Cart from API
  Future<void> loadCart(int userId) async {
    _isLoading = true;
    notifyListeners();

    _items = await _cartService.getCart(userId);

    _isLoading = false;
    notifyListeners();
  }

  // Clear Cart
  void clearCart() {
    _items = [];
    notifyListeners();
  }
}
