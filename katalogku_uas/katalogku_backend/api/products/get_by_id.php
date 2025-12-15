<?php
// File: api/products/get_by_id.php
include_once '../../config/database.php';
// http://localhost/katalogku_backend/api/products/get_by_id.php?id=1

// Ambil ID dari URL parameter (contoh: ?id=1)
if(isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "SELECT * FROM products WHERE id = :id LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":id", $id);
    $stmt->execute();

    if($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Format response JSON
        $product_item = array(
            "id" => $row['id'],
            "name" => $row['name'],
            "description" => $row['description'],
            "price" => $row['price'],
            "stock" => $row['stock'],
            "category" => $row['category'],
            "image_url" => $row['image_url']
        );

        echo json_encode([
            "success" => true,
            "data" => $product_item
        ]);
    } else {
        echo json_encode([
            "success" => false, 
            "message" => "Produk tidak ditemukan"
        ]);
    }
} else {
    echo json_encode([
        "success" => false, 
        "message" => "ID produk tidak disertakan"
    ]);
}
?>