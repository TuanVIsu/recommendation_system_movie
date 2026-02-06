<?php
// login_google/callback.php

// 1. QUAN TRỌNG NHẤT: Khởi tạo session ngay dòng đầu tiên
session_start();

require_once __DIR__ . '/google-config.php';

if (isset($_GET['code'])) {
    try {
        // Thực hiện đổi mã xác thực lấy Access Token
        $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
        
        // Kiểm tra nếu có lỗi trong quá trình lấy token
        if (isset($token['error'])) {
            throw new Exception("Lỗi xác thực Google: " . $token['error_description']);
        }

        $client->setAccessToken($token['access_token']);

        // Lấy thông tin người dùng từ Google
        $google_oauth = new Google_Service_Oauth2($client);
        $g_user = $google_oauth->userinfo->get();

        // Lưu thông tin vào các biến
        $g_id    = $g_user->id;
        $g_email = $g_user->email;
        $g_name  = $g_user->name;
        $g_pic   = $g_user->picture;

        // --- KẾT NỐI DATABASE VÀ KIỂM TRA USER ---
        
        // Kiểm tra user đã tồn tại chưa (check cả google_id lẫn email để tránh trùng lặp)
        $stmt = $conn->prepare("SELECT * FROM users WHERE google_id = ? OR email = ?");
        $stmt->execute([$g_id, $g_email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // --- TRƯỜNG HỢP 1: ĐÃ CÓ TÀI KHOẢN ---
            // Cập nhật thông tin mới nhất từ Google (Avatar, Tên)
            $update = $conn->prepare("UPDATE users SET full_name = ?, avatar_url = ?, google_id = ?, auth_provider = 'google' WHERE id = ?");
            $update->execute([$g_name, $g_pic, $g_id, $user['id']]);
            
            // Lưu Session (Quan trọng: Cập nhật lại thông tin mới nhất vào session luôn)
            $user['full_name'] = $g_name;
            $user['avatar_url'] = $g_pic;
            
            // Đảm bảo role không bị null (mặc định là 1)
            if (!isset($user['role']) || $user['role'] === null) {
                $user['role'] = 1; 
            }
            
            $_SESSION['user'] = $user;

        } else {
            // --- TRƯỜNG HỢP 2: NGƯỜI DÙNG MỚI ---
            // Tạo mới với auth_provider là 'google' và role mặc định là 1 (Thành viên)
            $sql = "INSERT INTO users (google_id, email, full_name, avatar_url, auth_provider, is_active, role) 
                    VALUES (?, ?, ?, ?, 'google', 1, 1)";
            $insert = $conn->prepare($sql);
            $insert->execute([$g_id, $g_email, $g_name, $g_pic]);
            
            $new_id = $conn->lastInsertId();
            
            // Lưu Session cho người mới
            $_SESSION['user'] = [
                'id' => $new_id, 
                'full_name' => $g_name, 
                'avatar_url' => $g_pic,
                'email' => $g_email,
                'role' => 1, // Rất quan trọng để header.php không bị lỗi
                'auth_provider' => 'google'
            ];
        }

        // Chuyển hướng về trang chủ (Dùng đường dẫn tương đối cho an toàn)
        header("Location: ../trangchu.php");
        exit();

    } catch (Exception $e) {
        die("Lỗi hệ thống: " . $e->getMessage());
    }
} else {
    // Nếu truy cập file này mà không có code (truy cập trực tiếp) -> Về trang chủ
    header("Location: ../trangchu.php");
    exit();
}
?>