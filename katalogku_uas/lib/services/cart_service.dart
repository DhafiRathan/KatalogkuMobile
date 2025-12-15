import 'dart:convert';
import 'package:http/http.dart' as http;
import '../config/api_config.dart';
import '../models/cart_item.dart';
import '../models/api_response.dart';

class CartService {
  // Add to Cart
  Future<ApiResponse> addToCart(int userId, int productId, int quantity) async {
    try {
      final response = await http.post(
        Uri.parse(ApiConfig.addCart),
        headers: {'Content-Type': 'application/json'},
        body: json.encode({
          'user_id': userId,
          'product_id': productId,
          'quantity': quantity,
        }),
      );

      final data = json.decode(response.body);
      return ApiResponse.fromJson(data);
    } catch (e) {
      return ApiResponse(success: false, message: 'Error: $e');
    }
  }

  // Get Cart Items
  Future<List<CartItem>> getCart(int userId) async {
    try {
      final response = await http.get(
        Uri.parse('${ApiConfig.getCart}?user_id=$userId'),
      );
      final data = json.decode(response.body);

      if (data['success']) {
        List<CartItem> cartItems = [];
        for (var item in data['data']) {
          cartItems.add(CartItem.fromJson(item));
        }
        return cartItems;
      }
      return [];
    } catch (e) {
      print('Error fetching cart: $e');
      return [];
    }
  }
}
