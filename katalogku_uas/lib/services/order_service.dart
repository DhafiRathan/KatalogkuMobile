import 'dart:convert';
import 'package:http/http.dart' as http;
import '../config/api_config.dart';
import '../models/api_response.dart';

class OrderService {
  // Create Order (Checkout)
  Future<ApiResponse> createOrder(
    int userId,
    double totalAmount,
    String shippingAddress,
  ) async {
    try {
      final response = await http.post(
        Uri.parse(ApiConfig.createOrder),
        headers: {'Content-Type': 'application/json'},
        body: json.encode({
          'user_id': userId,
          'total_amount': totalAmount,
          'shipping_address': shippingAddress,
        }),
      );

      final data = json.decode(response.body);
      return ApiResponse.fromJson(data);
    } catch (e) {
      return ApiResponse(success: false, message: 'Error: $e');
    }
  }

  // Get Order History
  Future<List<dynamic>> getOrders(int userId) async {
    try {
      final response = await http.get(
        Uri.parse('${ApiConfig.getOrders}?user_id=$userId'),
      );
      final data = json.decode(response.body);

      if (data['success']) {
        return data['data'];
      }
      return [];
    } catch (e) {
      print('Error fetching orders: $e');
      return [];
    }
  }
}
