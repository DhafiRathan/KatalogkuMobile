class User {
  final int userId;
  final String name;
  final String email;
  final String token;

  User({
    required this.userId,
    required this.name,
    required this.email,
    required this.token,
  });

  factory User.fromJson(Map<String, dynamic> json) {
    return User(
      userId: json['user_id'],
      name: json['name'],
      email: json['email'],
      token: json['token'],
    );
  }

  Map<String, dynamic> toJson() {
    return {'user_id': userId, 'name': name, 'email': email, 'token': token};
  }
}
