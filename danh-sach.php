<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh Sách Phim - HH3D</title>
    <link rel="stylesheet" href="trangchu.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body { background-color: #0f0f0f; color: #ddd; font-family: Arial, sans-serif; }
        .page-title { border-left: 5px solid #ff4757; padding-left: 15px; margin: 30px 0 25px 0; text-transform: uppercase; font-size: 22px; font-weight: bold; color: #ecf0f1; }
        
        .movie-grid { display: grid; grid-template-columns: repeat(5, 221px); gap: 25px; justify-content: center; margin-bottom: 50px; }

        /* Card Phim Dark Mode */
        .movie-card-item { 
            width: 221px; background: #1a1a1a; border-radius: 8px; 
            overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.5); 
            position: relative; transition: 0.3s ease; border: 1px solid #333;
        }
        .movie-card-item:hover { transform: translateY(-8px); border-color: #ff5e95; box-shadow: 0 8px 20px rgba(255, 94, 149, 0.2); }
        .movie-card-item img { width: 100%; height: 263px; object-fit: cover; transition: 0.5s; }
        .movie-card-item:hover img { transform: scale(1.1); }

        .movie-info { padding: 12px; }
        .movie-name { font-size: 14px; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: #fff; font-weight: 700; }
        .movie-alt-name { color: #e67e22; font-size: 11px; font-style: italic; margin: 4px 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .movie-meta { margin-top: 8px; font-size: 11px; color: #888; display: flex; justify-content: space-between; }

        /* SKELETON & BADGES */
        .skeleton { background: linear-gradient(110deg, #222 8%, #333 18%, #222 33%); background-size: 200% 100%; animation: 1.5s shine linear infinite; }
        @keyframes shine { to { background-position-x: -200%; } }
        
        .status-badge { position: absolute; top: 10px; left: 10px; padding: 4px 8px; border-radius: 4px; font-size: 10px; font-weight: bold; color: #fff; z-index: 10; text-transform: uppercase; }
        .bg-ongoing { background: #2ecc71; }
        .bg-completed { background: #e74c3c; }
        .bg-coming { background: #f1c40f; color: #000; }

        .rank-badge { position: absolute; top: 10px; right: 10px; width: 32px; height: 32px; background: rgba(0, 0, 0, 0.8); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 900; border: 2px solid #ff5e95; z-index: 11; }
        .rating-badge { position: absolute; top: 10px; right: 10px; background: rgba(241, 196, 15, 0.95); color: #000; padding: 3px 7px; border-radius: 4px; font-size: 11px; font-weight: 800; z-index: 10; }
    </style>
</head>
<body>

    <?php include 'header.php'; ?>

    <main class="container">
        <h2 id="page-title" class="page-title">Đang tải dữ liệu...</h2>
        <div id="movie-grid" class="movie-grid"></div>
    </main>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const urlParams = new URLSearchParams(window.location.search);
        const currentSort = urlParams.get('sort');
        const currentStatus = urlParams.get('status');
        
        showSkeletons();
        updateInitialTitle(urlParams);

        const apiParams = new URLSearchParams(urlParams);
        if(urlParams.get('q')) {
            apiParams.set('keyword', urlParams.get('q'));
            apiParams.delete('q');
        }

        fetch(`application/filter_movies.php?${apiParams.toString()}`)
            .then(res => res.json())
            .then(res => {
                const grid = document.getElementById('movie-grid');
                if (res.status === 'success' && res.data.length > 0) {
                    updateFinalTitle(res.genre_name, urlParams);
                    let moviesToRender = (currentSort === 'top-view') ? res.data.slice(0, 10) : res.data;
                    renderMovies(moviesToRender, currentSort, currentStatus);
                } else {
                    grid.innerHTML = `<div style="grid-column: 1/-1; text-align: center; padding: 50px; color: #888;"><h3>Không tìm thấy phim phù hợp.</h3></div>`;
                    updateFinalTitle(res.genre_name, urlParams);
                }
            });
    });

    function showSkeletons() {
        const grid = document.getElementById('movie-grid');
        grid.innerHTML = `<div class="movie-card-item"><div class="skeleton" style="height:263px"></div><div class="skeleton" style="height:20px;margin:10px"></div></div>`.repeat(10);
    }

    function renderMovies(data, sortType, statusType) {
        const grid = document.getElementById('movie-grid');
        grid.innerHTML = data.map((m, index) => {
            let badgeStt = '';
            const stt = parseInt(m.trang_thai);
            if (stt === 0) badgeStt = '<span class="status-badge bg-ongoing">Đang chiếu</span>';
            else if (stt === 1) badgeStt = '<span class="status-badge bg-completed">Hoàn thành</span>';
            else if (stt === 2) badgeStt = '<span class="status-badge bg-coming">Sắp chiếu</span>';

            let rightBadge = '';
            if (sortType === 'top-view') {
                const r = index + 1;
                rightBadge = `<div class="rank-badge" style="${r<=3?'background:#ff5e95;border-color:#fff':''}">${r}</div>`;
            } else if (!statusType) {
                const score = parseFloat(m.danh_gia) || 0;
                rightBadge = score > 0 ? `<div class="rating-badge"><i class="fas fa-star"></i> ${score.toFixed(1)}</div>` : '';
            }

            return `
                <a href="chitiet.php?slug=${m.ten_khong_dau}" style="text-decoration: none; color: inherit;">
                    <div class="movie-card-item">
                        ${badgeStt} ${rightBadge}
                        <img src="${m.anh_bia}" onerror="this.src='https://via.placeholder.com/221x263?text=No+Image'">
                        <div class="movie-info">
                            <h3 class="movie-name">${m.ten_phim}</h3>
                            <div class="movie-alt-name">${(m.ten_khac && m.ten_khac !== '0') ? m.ten_khac : '...'}</div>
                            <div class="movie-meta">
                                <span><i class="far fa-calendar-alt"></i> ${m.nam_phat_hanh}</span>
                                <span><i class="fas fa-eye"></i> ${parseInt(m.luot_xem).toLocaleString('vi-VN')}</span>
                            </div>
                        </div>
                    </div>
                </a>`;
        }).join('');
    }

    function updateInitialTitle(params) {
        const el = document.getElementById('page-title');
        const q = params.get('q');
        if (q) el.textContent = `Kết quả tìm kiếm cho: "${q}"`;
        else if (params.get('status') === 'ongoing') el.textContent = "Phim Đang Chiếu";
        else if (params.get('status') === 'completed') el.textContent = "Phim Đã Hoàn Thành";
        else if (params.get('sort') === 'top-view') el.textContent = "Bảng Xếp Hạng Top 10";
        else if (params.get('sort') === 'top-rating') el.textContent = "Phim Điểm Cao Nhất";
        else el.textContent = "Khám Phá Phim";
    }

    function updateFinalTitle(gn, params) {
        if (params.get('theloai_id')) document.getElementById('page-title').textContent = gn ? `Thể loại: ${gn}` : "Thể loại";
    }
    </script>
</body>
</html>