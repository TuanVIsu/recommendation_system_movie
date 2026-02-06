<?php
header('Content-Type: application/json');
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// 1. Kiểm tra quyền Admin trước khi trả về dữ liệu
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 0) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

require_once '../../db.php';

try {
    // 2. Lấy dữ liệu từ bảng 'users'
    $total_users = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();

    // 3. Lấy dữ liệu từ bảng 'phim' (Đã sửa từ 'movies' thành 'phim')
    $total_movies = $conn->query("SELECT COUNT(*) FROM phim")->fetchColumn();

    // 4. Lấy tổng lượt xem (Nếu bạn muốn hiển thị trên Dashboard)
    $total_views = $conn->query("SELECT SUM(luot_xem) FROM phim")->fetchColumn() ?: 0;

    echo json_encode([
        'status' => 'success',
        'total_users' => (int)$total_users,
        'total_movies' => (int)$total_movies,
        'total_views' => (int)$total_views
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'status' => 'error', 
        'message' => 'Lỗi SQL: ' . $e->getMessage()
    ]);
}
?>