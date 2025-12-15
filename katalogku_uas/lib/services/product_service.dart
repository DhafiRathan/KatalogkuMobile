import 'dart:convert';
import 'package:http/http.dart' as http;
import '../config/api_config.dart';
import '../models/product.dart';

class ProductService {
  // Get All Products
  Future<List<Product>> getAllProducts() async {
    try {
      final response = await http.get(Uri.parse(ApiConfig.products));
      final data = json.decode(response.body);

      if (data['success']) {
        List<Product> products = [];
        for (var item in data['data']) {
          products.add(Product.fromJson(item));
        }
        return products;
      }
      return [];
    } catch (e) {
      print('Error fetching products: $e');
      return [];
    }
  }

  // Get Product by ID
  Future<Product?> getProductById(int id) async {
    try {
      final response = await http.get(
        Uri.parse('${ApiConfig.productDetail}?id=$id'),
      );
      final data = json.decode(response.body);

      if (data['success']) {
        return Product.fromJson(data['data']);
      }
      return null;
    } catch (e) {
      print('Error fetching product detail: $e');
      return null;
    }
  }
}
