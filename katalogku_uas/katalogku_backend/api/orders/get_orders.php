<?php
// File: api/orders/get_orders.php
include_once '../../config/database.php';
// http://localhost/katalogku_backend/api/orders/get_orders.php?user_id=1

if(isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];

    $query = "SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":user_id", $user_id);
    $stmt->execute();

    $orders = array();
    $orders["success"] = true;
    $orders["data"] = array();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        array_push($orders["data"], $row);
    }

    echo json_encode($orders);

} else {
    echo json_encode(["success" => false, "message" => "User ID tidak ditemukan"]);
}
?>