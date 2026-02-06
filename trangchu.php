<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php'; 

// 1. Lấy danh sách thể loại cho Menu
$theloai = $conn->query("SELECT * FROM theloai")->fetchAll(PDO::FETCH_ASSOC);

// 2. Lấy Top 15 phim Thịnh hành
$trending = $conn->query("SELECT * FROM phim ORDER BY luot_xem DESC LIMIT 15")->fetchAll(PDO::FETCH_ASSOC);

// 3. Lấy 15 phim Mới cập nhật
$new_updates = $conn->query("SELECT * FROM phim ORDER BY ngay_tao DESC LIMIT 15")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thích Xem Phim - HH3D</title>
    <link rel="stylesheet" href="trangchu.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* --- CSS NÂNG CẤP GIAO DIỆN --- */
        .poster, .poster-sm {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            background: #000;
        }

        /* Hiệu ứng co giãn ảnh */
        .poster img, .poster-sm img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
            display: block;
        }

        /* Lớp phủ Gradient để hiện chữ ở góc dưới */
        .movie-meta-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 30px 12px 12px 12px;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.9));
            z-index: 3;
            pointer-events: none;
        }

        .movie-title-overlay {
            font-size: 0.95rem;
            color: #fff;
            margin: 0;
            font-weight: bold;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .alt-title-overlay {
            color: #ff9f43;
            font-size: 0.75rem;
            font-style: italic;
            margin-top: 3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Lớp phủ Overlay hiện nút chi tiết khi hover */
        .poster-overlay {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 4;
        }

        .btn-view-detail {
            background: #ff4757;
            color: #fff;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            transform: translateY(15px);
            transition: transform 0.3s ease;
        }

        /* Hiệu ứng Hover tổng hợp */
        .trending-card:hover .poster img, 
        .update-item:hover .poster-sm img {
            transform: scale(1.1); /* Phóng to ảnh */
        }

        .trending-card:hover .poster-overlay, 
        .update-item:hover .poster-overlay {
            opacity: 1;
        }

        .trending-card:hover .btn-view-detail, 
        .update-item:hover .btn-view-detail {
            transform: translateY(0);
        }

        /* Badge Điểm đánh giá góc trên phải */
        .rating-badge {
            position: absolute;
            top: 10px; right: 10px;
            background: rgba(241, 196, 15, 0.9);
            color: #000;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 800;
            z-index: 5;
            display: flex;
            align-items: center;
            gap: 3px;
        }

        /* Layout Grid và Slider */
        .trending-section { width: 100%; overflow: hidden; position: relative; margin-bottom: 40px; }
        .trending-container { display: flex; gap: 20px; transition: transform 0.8s ease-in-out; will-change: transform; }
        .trending-card { flex: 0 0 227px; text-decoration: none; color: inherit; }
        .trending-card .poster { width: 227px; height: 307px; }

        .updates-grid {
            display: grid;
            grid-template-columns: repeat(5, 221px);
            gap: 20px;
            justify-content: space-between;
        }
        .update-item { width: 221px; text-decoration: none; color: inherit; }
        .update-item .poster-sm { width: 221px; height: 263px; }

        .section-title { border-left: 5px solid #ff4757; padding-left: 15px; margin: 30px 0 20px 0; text-transform: uppercase; font-size: 1.2rem; }
        .ep-badge { position: absolute; top: 10px; left: 10px; background: #ff4757; color: #fff; padding: 2px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: bold; z-index: 5; }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <main class="container">
        <section class="trending">
            <h2 class="section-title"><i class="fas fa-fire"></i> ĐANG THỊNH HÀNH</h2>
            <div class="trending-section">
                <div class="trending-container" id="trendingSlider">
                    <?php foreach ($trending as $movie): ?>
                    <a href="chitiet.php?slug=<?= $movie['ten_khong_dau'] ?>" class="trending-card">
                        <div class="poster">
                            <span class="rating-badge">
                                <i class="fas fa-star"></i> <?= number_format($movie['danh_gia'], 1) ?>
                            </span>
                            
                            <img src="<?= $movie['anh_bia'] ?>" alt="<?= htmlspecialchars($movie['ten_phim']) ?>">
                            
                            <div class="movie-meta-overlay">
                                <h3 class="movie-title-overlay"><?= htmlspecialchars($movie['ten_phim']) ?></h3>
                                <?php if (!empty($movie['ten_khac']) && $movie['ten_khac'] !== '0'): ?>
                                    <p class="alt-title-overlay"><?= htmlspecialchars($movie['ten_khac']) ?></p>
                                <?php endif; ?>
                            </div>

                            <div class="poster-overlay">
                                <span class="btn-view-detail">Xem chi tiết</span>
                            </div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="new-updates">
            <h2 class="section-title">MỚI CẬP NHẬT</h2>
            <div class="updates-grid">
                <?php foreach ($new_updates as $movie): ?>
                <a href="chitiet.php?slug=<?= $movie['ten_khong_dau'] ?>" class="update-item">
                    <div class="poster-sm">
                        <span class="rating-badge">
                            <i class="fas fa-star"></i> <?= number_format($movie['danh_gia'], 1) ?>
                        </span>
                        
                        <img src="<?= $movie['anh_bia'] ?>" alt="<?= htmlspecialchars($movie['ten_phim']) ?>">
                        
                        <div class="movie-meta-overlay">
                            <h3 class="movie-title-overlay"><?= htmlspecialchars($movie['ten_phim']) ?></h3>
                            <?php if (!empty($movie['ten_khac']) && $movie['ten_khac'] !== '0'): ?>
                                <p class="alt-title-overlay"><?= htmlspecialchars($movie['ten_khac']) ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="poster-overlay">
                            <span class="btn-view-detail">Xem chi tiết</span>
                        </div>
                        
                        <span class="ep-badge">Tập mới</span>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const slider = document.getElementById('trendingSlider');
        const cards = document.querySelectorAll('.trending-card');
        
        if (slider && cards.length > 5) {
            let currentIndex = 0;
            const totalCards = cards.length;
            const cardWidth = 227; 
            const gap = 20;        
            const step = cardWidth + gap; 

            setInterval(() => {
                currentIndex++;
                if (currentIndex > totalCards - 5) {
                    currentIndex = 0;
                }
                const xOffset = currentIndex * step;
                slider.style.transform = `translateX(-${xOffset}px)`;
            }, 5000); 
        }
    });
    </script>
</body>
</html>