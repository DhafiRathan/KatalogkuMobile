<?php
// File: api/auth/register.php
// http://localhost/katalogku_backend/api/auth/register.php
include_once '../../config/database.php';

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->name) && !empty($data->email) && !empty($data->password)) {
    // Cek apakah email sudah ada
    $checkQuery = "SELECT id FROM users WHERE email = :email";
    // Pastikan $db dikenali (dari file database.php)
    $stmt = $db->prepare($checkQuery);
    $stmt->bindParam(":email", $data->email);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        echo json_encode(["success" => false, "message" => "Email sudah terdaftar"]);
    } else {
        // Insert user baru
        $query = "INSERT INTO users SET name=:name, email=:email, password=:password";
        $stmt = $db->prepare($query);

        $stmt->bindParam(":name", $data->name);
        $stmt->bindParam(":email", $data->email);
        $stmt->bindParam(":password", $data->password);

        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Register berhasil"]);
        } else {
            echo json_encode(["success" => false, "message" => "Gagal register"]);
        }
    }
} else {
    echo json_encode(["success" => false, "message" => "Data tidak lengkap"]);
}
