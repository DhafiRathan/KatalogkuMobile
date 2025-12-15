<?php
// File: api/auth/login.php
include_once '../../config/database.php';

// Ambil data JSON yang dikirim user
$data = json_decode(file_get_contents("php://input"));

// Cek apakah email & password dikirim
if(!empty($data->email) && !empty($data->password)) {
    
    // Cari user berdasarkan email
    $query = "SELECT id, name, email, password FROM users WHERE email = :email LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":email", $data->email);
    $stmt->execute();
    
    // Jika user ditemukan
    if($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Cek password (karena di register kita belum pakai hash, kita bandingkan langsung dulu)
        if($data->password == $row['password']) {
            
            // Login Berhasil! Kirim balik data user & token dummy
            echo json_encode([
                "success" => true,
                "message" => "Login berhasil",
                "data" => [
                    "user_id" => $row['id'],
                    "name" => $row['name'],
                    "email" => $row['email'],
                    "token" => bin2hex(random_bytes(16)) // Contoh token acak
                ]
            ]);
        } else {
            echo json_encode(["success" => false, "message" => "Password salah"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Email tidak terdaftar"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Email dan Password wajib diisi"]);
}
?>