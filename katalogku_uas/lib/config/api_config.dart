class ApiConfig {
  // Kalau pakai Emulator Android (laptop sama)
  static const String baseUrl = 'http://10.0.2.2/katalogku_backend';

  // Kalau pakai HP Real (ganti IP laptop backend)

  // static const String baseUrl = 'http://192.168.1.5/katalogku_backend';

  // Endpoints
  static const String login = '$baseUrl/api/auth/login.php';
  static const String register = '$baseUrl/api/auth/register.php';
  static const String products = '$baseUrl/api/products/get_all.php';
  static const String productDetail = '$baseUrl/api/products/get_by_id.php';
  static const String addCart = '$baseUrl/api/cart/add_item.php';
  static const String getCart = '$baseUrl/api/cart/get_cart.php';
  static const String createOrder = '$baseUrl/api/orders/create_order.php';
  static const String getOrders = '$baseUrl/api/orders/get_orders.php';

  // Image URL
  static const String imageUrl = '$baseUrl/uploads/products/';
}
