<?php
// File: api/cart/add_item.php
include_once '../../config/database.php';
// http://localhost/katalogku_backend/api/cart/add_item.php

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->product_id)) {
    $user_id = $data->user_id;
    $product_id = $data->product_id;
    $quantity = isset($data->quantity) ? $data->quantity : 1;

    // 1. Cek apakah produk sudah ada di keranjang user ini?
    $checkQuery = "SELECT id, quantity FROM carts WHERE user_id = :user_id AND product_id = :product_id";
    $stmt = $db->prepare($checkQuery);
    $stmt->bindParam(":user_id", $user_id);
    $stmt->bindParam(":product_id", $product_id);
    $stmt->execute();

    if($stmt->rowCount() > 0) {
        // Jika sudah ada, update quantity-nya saja
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $new_quantity = $row['quantity'] + $quantity;
        $cart_id = $row['id'];

        $updateQuery = "UPDATE carts SET quantity = :quantity WHERE id = :id";
        $updateStmt = $db->prepare($updateQuery);
        $updateStmt->bindParam(":quantity", $new_quantity);
        $updateStmt->bindParam(":id", $cart_id);
        
        if($updateStmt->execute()) {
            echo json_encode(["success" => true, "message" => "Jumlah produk diperbarui di keranjang"]);
        } else {
            echo json_encode(["success" => false, "message" => "Gagal update keranjang"]);
        }

    } else {
        // Jika belum ada, masukkan data baru
        $insertQuery = "INSERT INTO carts (user_id, product_id, quantity) VALUES (:user_id, :product_id, :quantity)";
        $insertStmt = $db->prepare($insertQuery);
        $insertStmt->bindParam(":user_id", $user_id);
        $insertStmt->bindParam(":product_id", $product_id);
        $insertStmt->bindParam(":quantity", $quantity);

        if($insertStmt->execute()) {
            echo json_encode(["success" => true, "message" => "Produk masuk keranjang"]);
        } else {
            echo json_encode(["success" => false, "message" => "Gagal tambah ke keranjang"]);
        }
    }
} else {
    echo json_encode(["success" => false, "message" => "Data tidak lengkap"]);
}
?>