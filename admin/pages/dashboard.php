<?php
// Sử dụng __DIR__ để đường dẫn file luôn chính xác dù nạp từ file nào
require_once __DIR__ . '/../../db.php';

// 1. Khởi tạo các giá trị mặc định
$u_count = 0;
$m_count = 0;
$c_count = 0;
$recent_users = [];

try {
    // 2. Thống kê tổng thành viên
    $u_count = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn() ?: 0;

    // 3. Thống kê tổng phim (Lấy từ bảng 'phim' bạn vừa tạo)
    // Kiểm tra bảng tồn tại trước khi truy vấn
    $check_phim = $conn->query("SHOW TABLES LIKE 'phim'")->rowCount();
    if ($check_phim > 0) {
        $m_count = $conn->query("SELECT COUNT(*) FROM phim")->fetchColumn() ?: 0;
    }

    // 4. Thống kê bình luận mới (Nếu bạn có bảng comments)
    $check_comments = $conn->query("SHOW TABLES LIKE 'comments'")->rowCount();
    if ($check_comments > 0) {
        $c_count = $conn->query("SELECT COUNT(*) FROM comments")->fetchColumn() ?: 0;
    }

    // 5. Lấy danh sách 5 thành viên mới nhất
    $recent_users = $conn->query("SELECT * FROM users ORDER BY id DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Nếu có lỗi, in ra để debug (chỉ dùng khi đang phát triển)
    // echo "Lỗi truy vấn: " . $e->getMessage();
}
?>

<div class="card-stats">
    <div class="stat-box">
        <small><i class="fas fa-users"></i> TỔNG THÀNH VIÊN</small>
        <h2><?= number_format($u_count) ?></h2>
    </div>
    <div class="stat-box" style="border-color: #2ecc71">
        <small><i class="fas fa-film"></i> PHIM TRỰC TUYẾN</small>
        <h2><?= number_format($m_count) ?></h2> </div>
    <div class="stat-box" style="border-color: #f1c40f">
        <small><i class="fas fa-comments"></i> BÌNH LUẬN MỚI</small>
        <h2><?= number_format($c_count) ?></h2> </div>
</div>

<div style="background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.03);">
    <h3 style="margin-bottom: 20px; color: #2c3e50;"><i class="fas fa-user-plus"></i> Thành viên mới gia nhập</h3>
    <table>
        <thead>
            <tr>
                <th>Tên</th>
                <th>Email</th>
                <th>Ngày đăng ký</th>
                <th>Trạng thái</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($recent_users)): ?>
                <?php foreach($recent_users as $u): ?>
                <tr>
                    <td><b><?= htmlspecialchars($u['full_name'] ?? 'Chưa đặt tên') ?></b></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                    <td>
                        <?php if(($u['is_active'] ?? 1) == 1): ?>
                            <span style="color: #27ae60; font-weight: bold;"><i class="fas fa-check-circle"></i> Hoạt động</span>
                        <?php else: ?>
                            <span style="color: #e74c3c; font-weight: bold;"><i class="fas fa-times-circle"></i> Bị khóa</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center; padding: 20px;">Chưa có dữ liệu người dùng.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>