<?php
// File: api/orders/create_order.php
include_once '../../config/database.php';
// http://localhost/katalogku_backend/api/orders/create_order.php

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->total_amount) && !empty($data->shipping_address)) {
    
    try {
        // 1. Mulai Transaksi (Semua sukses atau tidak sama sekali)
        $db->beginTransaction();

        // 2. Simpan data ke tabel 'orders'
        $queryOrder = "INSERT INTO orders (user_id, total_amount, shipping_address, status) 
                       VALUES (:user_id, :total_amount, :shipping_address, 'pending')";
        $stmtOrder = $db->prepare($queryOrder);
        $stmtOrder->bindParam(":user_id", $data->user_id);
        $stmtOrder->bindParam(":total_amount", $data->total_amount);
        $stmtOrder->bindParam(":shipping_address", $data->shipping_address);
        $stmtOrder->execute();

        // Ambil ID order yang baru saja dibuat
        $order_id = $db->lastInsertId();

        // 3. Ambil semua barang dari keranjang user
        $queryCart = "SELECT c.product_id, c.quantity, p.price 
                      FROM carts c 
                      JOIN products p ON c.product_id = p.id 
                      WHERE c.user_id = :user_id";
        $stmtCart = $db->prepare($queryCart);
        $stmtCart->bindParam(":user_id", $data->user_id);
        $stmtCart->execute();
        $cart_items = $stmtCart->fetchAll(PDO::FETCH_ASSOC);

        if(count($cart_items) == 0) {
            // Kalau keranjang kosong, batalkan semua
            $db->rollBack();
            echo json_encode(["success" => false, "message" => "Keranjang kosong"]);
            exit();
        }

        // 4. Pindahkan item keranjang ke tabel 'order_items'
        $queryOrderItem = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                           VALUES (:order_id, :product_id, :quantity, :price)";
        $stmtOrderItem = $db->prepare($queryOrderItem);

        foreach($cart_items as $item) {
            $stmtOrderItem->bindParam(":order_id", $order_id);
            $stmtOrderItem->bindParam(":product_id", $item['product_id']);
            $stmtOrderItem->bindParam(":quantity", $item['quantity']);
            $stmtOrderItem->bindParam(":price", $item['price']);
            $stmtOrderItem->execute();
        }

        // 5. Kosongkan keranjang user (Hapus data di carts)
        $queryClearCart = "DELETE FROM carts WHERE user_id = :user_id";
        $stmtClear = $db->prepare($queryClearCart);
        $stmtClear->bindParam(":user_id", $data->user_id);
        $stmtClear->execute();

        // 6. Simpan permanen (Commit)
        $db->commit();

        echo json_encode(["success" => true, "message" => "Order berhasil dibuat"]);

    } catch (Exception $e) {
        // Jika ada error, batalkan semua perubahan (Rollback)
        $db->rollBack();
        echo json_encode(["success" => false, "message" => "Gagal membuat order: " . $e->getMessage()]);
    }

} else {
    echo json_encode(["success" => false, "message" => "Data tidak lengkap"]);
}
?>