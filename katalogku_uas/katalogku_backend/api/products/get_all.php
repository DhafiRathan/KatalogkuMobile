<?php
// File: api/products/get_all.php
include_once '../../config/database.php';
// http://localhost/katalogku_backend/api/products/get_all.php

// Query untuk mengambil semua produk
$query = "SELECT * FROM products ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();

$num = $stmt->rowCount();

if($num > 0) {
    $products_arr = array();
    $products_arr["success"] = true;
    $products_arr["data"] = array();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        extract($row);

        $product_item = array(
            "id" => $id,
            "name" => $name,
            "description" => $description,
            "price" => $price,
            "stock" => $stock,
            "category" => $category,
            "image_url" => $image_url
        );

        array_push($products_arr["data"], $product_item);
    }

    echo json_encode($products_arr);
} else {
    echo json_encode([
        "success" => false, 
        "message" => "Tidak ada produk ditemukan"
    ]);
}
?>