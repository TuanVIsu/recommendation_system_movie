<?php
// 1. KHỞI TẠO SESSION & KẾT NỐI
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Kiểm tra đăng nhập
if (!isset($_SESSION['user'])) {
    header("Location: trangchu.php");
    exit();
}

require_once 'db.php';
$user_id = $_SESSION['user']['id'];

// 2. TRUY VẤN DỮ LIỆU
// Lấy thêm danh_gia để hiển thị số sao
$sql = "SELECT p.*, yt.ngay_tao as thoi_gian_thich 
        FROM phim p 
        INNER JOIN yeu_thich yt ON p.id = yt.phim_id 
        WHERE yt.user_id = ? 
        ORDER BY yt.ngay_tao DESC";

$stmt = $conn->prepare($sql);
$stmt->execute([$user_id]);
$fav_movies = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Phim Yêu Thích - Bộ Sưu Tập Của Bạn</title>
    <style>
        body { background-color: #0f0f0f; color: #ddd; font-family: 'Segoe UI', sans-serif; }
        
        .page-header {
            border-bottom: 1px solid #333;
            padding-bottom: 20px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .section-title {
            font-size: 24px; color: #fff; text-transform: uppercase; margin: 0;
            display: flex; align-items: center; gap: 10px;
        }

        /* GRID SYSTEM */
        .movie-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }

        /* CARD PHIM */
        .movie-card {
            background: #1a1a1a;
            border-radius: 8px;
            overflow: hidden;
            position: relative;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
            display: block;
            text-decoration: none;
            color: inherit;
        }

        .movie-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(255, 94, 149, 0.2);
            border: 1px solid #ff5e95; /* Viền hồng khi hover */
        }

        /* ẢNH POSTER */
        .poster-wrapper {
            position: relative;
            padding-top: 140%; /* Aspect Ratio 2:3 chuẩn poster */
            overflow: hidden;
        }
        .poster-wrapper img {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            object-fit: cover; transition: 0.5s;
        }
        .movie-card:hover .poster-wrapper img { transform: scale(1.1); }

        /* NÚT XÓA NHANH (Thùng rác) */
        .btn-remove-fav {
            position: absolute; top: 10px; right: 10px;
            background: rgba(0,0,0,0.7); color: #ff4757;
            width: 30px; height: 30px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            border: 1px solid #ff4757; cursor: pointer; z-index: 10;
            opacity: 0; transition: 0.3s;
        }
        .movie-card:hover .btn-remove-fav { opacity: 1; }
        .btn-remove-fav:hover { background: #ff4757; color: #fff; transform: scale(1.1); }

        /* BADGE TRẠNG THÁI */
        .status-badge {
            position: absolute; top: 10px; left: 10px;
            padding: 4px 8px; border-radius: 4px; font-size: 10px; 
            font-weight: bold; color: #fff; z-index: 5; text-transform: uppercase;
            box-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }
        .bg-ongoing { background: #2ecc71; }
        .bg-completed { background: #e74c3c; }
        .bg-coming { background: #f1c40f; color: #000; }

        /* THÔNG TIN PHIM */
        .card-info { padding: 12px; }
        .movie-name { 
            font-size: 15px; font-weight: 700; color: #fff; margin: 0 0 5px 0;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .movie-meta {
            display: flex; justify-content: space-between;
            font-size: 12px; color: #888;
        }
        .rating-star { color: #f1c40f; font-size: 11px; margin-right: 3px; }

        /* EMPTY STATE */
        .empty-state {
            grid-column: 1/-1; text-align: center; padding: 60px 20px;
            background: #181818; border-radius: 12px; border: 1px dashed #333;
        }
        .btn-discover {
            display: inline-block; margin-top: 15px; padding: 10px 25px;
            background: #ff5e95; color: #fff; text-decoration: none;
            border-radius: 30px; font-weight: bold; transition: 0.3s;
        }
        .btn-discover:hover { background: #ff3377; box-shadow: 0 4px 10px rgba(255, 51, 119, 0.4); }
    </style>
</head>
<body>

<main class="container">
    <div class="page-header">
        <h2 class="section-title">
            <i class="fas fa-heart" style="color: #ff4757;"></i> &nbsp;Bộ Sưu Tập Của Bạn
        </h2>
        <span style="color: #888; font-size: 14px;">(<?= count($fav_movies) ?> phim)</span>
    </div>
    
    <div class="movie-grid" id="favGrid">
        <?php if (count($fav_movies) > 0): ?>
            <?php foreach ($fav_movies as $m): ?>
                <?php 
                    // Xử lý trạng thái hiển thị
                    $statusText = 'Đang chiếu'; $statusClass = 'bg-ongoing';
                    if ($m['trang_thai'] == 1) { $statusText = 'Hoàn thành'; $statusClass = 'bg-completed'; }
                    elseif ($m['trang_thai'] == 2) { $statusText = 'Sắp chiếu'; $statusClass = 'bg-coming'; }
                ?>
                
                <div class="movie-card-wrapper" id="card-<?= $m['id'] ?>">
                    <a href="chitiet.php?slug=<?= $m['ten_khong_dau'] ?>" class="movie-card">
                        
                        <div class="btn-remove-fav" onclick="removeFavorite(event, <?= $m['id'] ?>)" title="Bỏ thích">
                            <i class="fas fa-trash-alt"></i>
                        </div>

                        <div class="poster-wrapper">
                            <span class="status-badge <?= $statusClass ?>"><?= $statusText ?></span>
                            <img src="<?= $m['anh_bia'] ?>" onerror="this.src='https://via.placeholder.com/200x300?text=No+Image'">
                        </div>

                        <div class="card-info">
                            <h3 class="movie-name" title="<?= htmlspecialchars($m['ten_phim']) ?>"><?= $m['ten_phim'] ?></h3>
                            <div class="movie-meta">
                                <span><?= $m['nam_phat_hanh'] ?></span>
                                <span>
                                    <i class="fas fa-star rating-star"></i> <?= ($m['danh_gia'] > 0) ? number_format($m['danh_gia'], 1) : 'N/A' ?>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <img src="https://i.pinimg.com/originals/cf/1e/28/cf1e282c683319412506b7add662a9fb.png" style="width: 150px; opacity: 0.7; margin-bottom: 20px;">
                <h3 style="color: #ccc;">Danh sách yêu thích trống</h3>
                <p style="color: #777;">Hãy tìm những bộ phim hay và thêm vào bộ sưu tập nhé!</p>
                <a href="trangchu.php" class="btn-discover"><i class="fas fa-compass"></i> Khám phá ngay</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
function removeFavorite(event, phimId) {
    // Ngăn chặn hành vi click thẻ <a> (không chuyển trang)
    event.preventDefault(); 
    event.stopPropagation();

    if(!confirm("Bạn có chắc muốn xóa phim này khỏi danh sách yêu thích?")) return;

    const btn = event.currentTarget;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>'; // Hiệu ứng loading

    const formData = new FormData();
    formData.append('phim_id', phimId);

    fetch('application/api_toggle_favorite.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(res => {
        if (res.status === 'success' && res.action === 'removed') {
            // Hiệu ứng xóa mượt mà
            const card = document.getElementById('card-' + phimId);
            card.style.transition = "all 0.5s ease";
            card.style.transform = "scale(0)";
            card.style.opacity = "0";
            
            setTimeout(() => {
                card.remove();
                // Kiểm tra nếu hết phim thì reload để hiện Empty State
                if(document.querySelectorAll('.movie-card-wrapper').length === 0) {
                    location.reload();
                }
            }, 500);
        } else {
            alert("Lỗi: " + res.message);
            btn.innerHTML = '<i class="fas fa-trash-alt"></i>';
        }
    })
    .catch(err => {
        console.error(err);
        alert("Lỗi kết nối server!");
        btn.innerHTML = '<i class="fas fa-trash-alt"></i>';
    });
}
</script>

</body>
</html>