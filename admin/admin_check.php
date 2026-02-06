<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 0) {
    // Kiểm tra nếu là yêu cầu AJAX
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('HTTP/1.1 403 Forbidden');
        echo json_encode(['status' => 'error', 'message' => 'Bạn không có quyền truy cập!']);
        exit();
    } else {
        // Nếu là truy cập trực tiếp qua trình duyệt
        echo "<script>alert('Bạn không có quyền truy cập!'); window.location='../trangchu.php';</script>";
        exit();
    }
}
?>