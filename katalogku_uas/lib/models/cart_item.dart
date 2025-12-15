class CartItem {
  final int cartId;
  final int productId;
  final String name;
  final double price;
  final String imageUrl;
  final int quantity;
  final double subtotal;

  CartItem({
    required this.cartId,
    required this.productId,
    required this.name,
    required this.price,
    required this.imageUrl,
    required this.quantity,
    required this.subtotal,
  });

  factory CartItem.fromJson(Map<String, dynamic> json) {
    return CartItem(
      cartId: int.parse(json['cart_id'].toString()),
      productId: int.parse(json['product_id'].toString()),
      name: json['name'],
      price: double.parse(json['price'].toString()),
      imageUrl: json['image_url'] ?? '',
      quantity: int.parse(json['quantity'].toString()),
      subtotal: double.parse(json['subtotal'].toString()),
    );
  }
}
