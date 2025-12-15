<?php
// File: api/cart/get_cart.php
include_once '../../config/database.php';
http://localhost/katalogku_backend/api/cart/get_cart.php?user_id=1

if(isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];

    // Join tabel carts dengan products untuk ambil detail barang
    $query = "SELECT c.id as cart_id, p.id as product_id, p.name, p.price, p.image_url, c.quantity 
              FROM carts c 
              JOIN products p ON c.product_id = p.id 
              WHERE c.user_id = :user_id";
              
    $stmt = $db->prepare($query);
    $stmt->bindParam(":user_id", $user_id);
    $stmt->execute();

    $cart_items = array();
    $cart_items["success"] = true;
    $cart_items["data"] = array();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Hitung subtotal per item
        $row['subtotal'] = $row['price'] * $row['quantity'];
        array_push($cart_items["data"], $row);
    }

    echo json_encode($cart_items);

} else {
    echo json_encode(["success" => false, "message" => "User ID tidak ditemukan"]);
}
?>