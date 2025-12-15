import 'dart:convert';
import 'package:http/http.dart' as http;
import '../config/api_config.dart';
import '../models/api_response.dart';
import '../models/user.dart';

class AuthService {
  // Register
  Future<ApiResponse> register(
    String name,
    String email,
    String password,
  ) async {
    try {
      final response = await http.post(
        Uri.parse(ApiConfig.register),
        headers: {'Content-Type': 'application/json'},
        body: json.encode({'name': name, 'email': email, 'password': password}),
      );

      final data = json.decode(response.body);
      return ApiResponse.fromJson(data);
    } catch (e) {
      return ApiResponse(success: false, message: 'Error: $e');
    }
  }

  // Login
  Future<ApiResponse> login(String email, String password) async {
    try {
      final response = await http.post(
        Uri.parse(ApiConfig.login),
        headers: {'Content-Type': 'application/json'},
        body: json.encode({'email': email, 'password': password}),
      );

      final data = json.decode(response.body);

      if (data['success']) {
        User user = User.fromJson(data['data']);
        return ApiResponse(success: true, message: data['message'], data: user);
      }

      return ApiResponse.fromJson(data);
    } catch (e) {
      return ApiResponse(success: false, message: 'Error: $e');
    }
  }
}
