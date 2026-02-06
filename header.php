<?php
// LƯU Ý QUAN TRỌNG: Không gọi session_start() ở đây nữa.
// Hãy đảm bảo tất cả các file chính (trangchu.php, danh-sach.php...) 
// đều đã có session_start() ở dòng ĐẦU TIÊN.

// 1. Kết nối Database (Chỉ kết nối nếu chưa có biến $conn)
if (!isset($conn)) {
    if (file_exists('db.php')) { require_once 'db.php'; } 
    elseif (file_exists('../db.php')) { require_once '../db.php'; }
}

// 2. Cấu hình Google Login
// Kiểm tra đường dẫn để include đúng file config
$configPath = 'login_google/google-config.php';
if (!file_exists($configPath)) { $configPath = '../login_google/google-config.php'; }
if (file_exists($configPath)) { require_once $configPath; }

// 3. Hàm lấy Avatar
if (!function_exists('getAvatarUrl')) {
    function getAvatarUrl($url, $name) {
        if (!empty($url)) { return $url; }
        return "https://ui-avatars.com/api/?name=" . urlencode($name) . "&background=ff5e95&color=fff&size=128";
    }
}

// 4. Kiểm tra Active Menu
$current_page = basename($_SERVER['PHP_SELF']);
if (!function_exists('is_active')) {
    function is_active($page, $param_key = '', $param_val = '') {
        global $current_page;
        if ($current_page !== $page) return '';
        if ($param_key === '') return 'active';
        return (isset($_GET[$param_key]) && $_GET[$param_key] == $param_val) ? 'active' : '';
    }
}

// 5. Lấy danh sách thể loại
try {
    // Kiểm tra biến $conn trước khi dùng để tránh lỗi
    if (isset($conn)) {
        $list_theloai = $conn->query("SELECT * FROM theloai ORDER BY theloai_name ASC")->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $list_theloai = [];
    }
} catch (PDOException $e) { $list_theloai = []; }

$is_logged_in = isset($_SESSION['user']);
$user_data = $is_logged_in ? $_SESSION['user'] : null;
$user_role = $user_data ? (int)($user_data['role'] ?? 1) : 1; 
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="trangchu.css?v=<?= time(); ?>">

<header class="site-header">
    <div class="header-top">
        <div class="container">
            <div class="flex-header">
                <div class="logo">
                    <a href="trangchu.php">
                        <img src="logo.png" alt="Logo" style="width: 116px; height: 62px; display: block; object-fit: contain;position:absolute ; top: 3px;">
                    </a>
                </div>
<div class="search-box">
    <form action="danh-sach.php" method="GET" autocomplete="off">
        <i class="fas fa-search"></i>
        <input type="text" id="searchInput" name="q" 
               placeholder="Tìm tên phim, thể loại, nội dung..." 
               value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
        
        <div id="searchSuggestions" class="search-suggestions"></div>
    </form>
</div>

                <div class="header-icons" style="display: flex; align-items: center;">
                    <button title="Lịch sử" class="btn-icon-head"><i class="fas fa-history"></i></button>
                    <a href="activities.php?tab=favorites" title="Bộ sưu tập" class="btn-icon-head" style="text-decoration: none;">
                        <i class="fas fa-bookmark"></i>
                    </a>                    
                    
                    <?php if ($is_logged_in): 
                        $user_name = $user_data['full_name'] ?? 'Thành viên';
                        $user_avatar = getAvatarUrl($user_data['avatar_url'] ?? ($user_data['avatar'] ?? ''), $user_name);
                    ?>
                        <div class="user-menu-container">
                            <div class="user-avatar-wrapper" onclick="toggleUserMenu(event)">
                                <img src="<?= $user_avatar ?>" class="nav-avatar" alt="Avatar">
                                <?php if($user_role === 0): ?>
                                    <span class="admin-badge"><i class="fas fa-crown"></i></span>
                                <?php endif; ?>
                            </div>
                            
                            <div id="userDropdown" class="user-dropdown-box">
                                <div class="user-header">
                                    <img src="<?= $user_avatar ?>" class="menu-avatar-large">
                                    <div class="user-info-text">
                                        <span class="user-display-name"><?= htmlspecialchars($user_name) ?></span>
                                        <span class="user-role-text" style="color: <?= ($user_role === 0) ? '#ff4d4d' : '#888' ?>;">
                                            <?= ($user_role === 0) ? 'Quản trị viên' : 'Thành viên' ?>
                                        </span>
                                    </div>
                                </div>

                                <ul class="user-links">
                                    <?php if ($user_role === 0): ?>
                                        <li class="admin-link-item">
                                            <a href="admin/index_admin.php">
                                                <i class="fas fa-user-shield"></i> TRANG QUẢN TRỊ <i class="fas fa-chevron-right arrow"></i>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                    <li><a href="profile.php"><i class="fas fa-id-card"></i> Hồ sơ cá nhân</a></li>
                                    <li class="logout-item"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a></li>
                                </ul>
                            </div>
                        </div>
                    <?php else: ?>
                        <button class="btn-icon-head" onclick="openLoginModal()" title="Đăng nhập"><i class="fas fa-user-circle"></i></button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <nav class="main-nav">
        <div class="container">
            <ul class="nav-list">
                <li class="<?= is_active('trangchu.php') ?>"><a href="trangchu.php"><i class="fas fa-home"></i> Trang Chủ</a></li>
                <li class="has-dropdown <?= is_active('danh-sach.php', 'theloai_id') ?>">
                    <a href="#"><i class="fas fa-th-list"></i> Thể Loại <i class="fas fa-caret-down"></i></a>
                    <ul class="dropdown-content">
                        <?php foreach ($list_theloai as $tl): ?>
                            <li><a href="danh-sach.php?theloai_id=<?= $tl['id'] ?>"><?= htmlspecialchars($tl['theloai_name']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
                <li class="<?= is_active('danh-sach.php', 'status', 'ongoing') ?>"><a href="danh-sach.php?status=ongoing"><i class="fas fa-sync-alt"></i> Đang Chiếu</a></li>
                <li class="<?= is_active('danh-sach.php', 'status', 'completed') ?>"><a href="danh-sach.php?status=completed"><i class="fas fa-check-double"></i> Hoàn Thành</a></li>
                <li class="<?= is_active('danh-sach.php', 'sort', 'top-view') ?>"><a href="danh-sach.php?sort=top-view"><i class="fas fa-fire"></i> BXH Top 10</a></li>
                <li class="<?= is_active('danh-sach.php', 'sort', 'top-rating') ?>"><a href="danh-sach.php?sort=top-rating"><i class="fas fa-star"></i> Đánh Giá Cao</a></li>
            </ul>
        </div>
    </nav>
</header>

<div id="loginModal" class="auth-modal">
    <div class="modal-overlay" onclick="closeLoginModal()"></div>
    <div class="modal-container">
        <button class="modal-close" onclick="closeLoginModal()">&times;</button>
        <h2 style="margin-bottom: 25px; font-size: 20px;">Đăng Nhập Hệ Thống</h2>
        
        <?php if(isset($client)): ?>
        <a href="<?= $client->createAuthUrl() ?>" class="btn-google-login">
            <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" alt="Google">
            Tiếp tục với Google
        </a>
        <?php endif; ?>

        <form action="login_process.php" method="POST" class="auth-form">
            <input type="text" name="email_or_user" placeholder="Tài khoản hoặc Email" required>
            <input type="password" name="password" placeholder="Mật khẩu" required>
            <button type="submit" class="btn-submit-login">ĐĂNG NHẬP</button>
        </form>
    </div>
</div>

<script>
function openLoginModal() { document.getElementById('loginModal').style.display = 'flex'; }
function closeLoginModal() { document.getElementById('loginModal').style.display = 'none'; }

function toggleUserMenu(event) {
    event.stopPropagation();
    const dropdown = document.getElementById('userDropdown');
    dropdown.style.display = (dropdown.style.display === 'block') ? 'none' : 'block';
}

window.onclick = function(event) {
    const dropdown = document.getElementById('userDropdown');
    const avatar = document.querySelector('.user-avatar-wrapper');
    if (dropdown && dropdown.style.display === 'block') {
        if (!dropdown.contains(event.target) && !avatar.contains(event.target)) {
            dropdown.style.display = 'none';
        }
    }
}
document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById('searchInput');
    const suggestionsBox = document.getElementById('searchSuggestions');
    let timeoutId = null;

    // Hàm gọi API
    function fetchSuggestions(keyword) {
        if (!keyword || keyword.length < 2) { // Chỉ tìm khi gõ trên 1 ký tự
            suggestionsBox.style.display = 'none';
            return;
        }

        // Gọi API filter_movies.php chúng ta đã làm
        fetch(`application/filter_movies.php?keyword=${encodeURIComponent(keyword)}`)
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success' && data.data.length > 0) {
                    renderSuggestions(data.data);
                } else {
                    suggestionsBox.style.display = 'none';
                }
            })
            .catch(err => console.error("Lỗi Live Search:", err));
    }

    // Hàm hiển thị kết quả ra HTML
    function renderSuggestions(movies) {
        // Chỉ lấy tối đa 5 phim đầu tiên để hiển thị cho gọn
        const topMovies = movies.slice(0, 5);
        
        const html = topMovies.map(m => {
            // Xử lý tên khác
            const altName = (m.ten_khac && m.ten_khac !== '0') ? m.ten_khac : '';
            
            return `
                <a href="chitiet.php?slug=${m.ten_khong_dau}" class="suggestion-item">
                    <img src="${m.anh_bia}" onerror="this.src='https://via.placeholder.com/40x55?text=No+Img'">
                    <div class="suggestion-info">
                        <h4>${m.ten_phim}</h4>
                        ${altName ? `<span class="alt-name">${altName}</span>` : ''}
                        <span>${m.nam_phat_hanh} • ${parseFloat(m.danh_gia).toFixed(1)} <i class="fas fa-star" style="color:#f1c40f; font-size:10px"></i></span>
                    </div>
                </a>
            `;
        }).join('');

        // Thêm nút "Xem tất cả kết quả" ở cuối
        const viewAllUrl = `danh-sach.php?q=${encodeURIComponent(searchInput.value)}`;
        const footerLink = `
            <a href="${viewAllUrl}" class="suggestion-item" style="justify-content: center; color: #ff5e95; font-weight: bold;">
                Xem tất cả kết quả cho "${searchInput.value}"
            </a>
        `;

        suggestionsBox.innerHTML = html + footerLink;
        suggestionsBox.style.display = 'block';
    }

    // Sự kiện khi người dùng gõ (Sử dụng Debounce để tránh gọi API quá nhiều)
    searchInput.addEventListener('input', function() {
        const keyword = this.value.trim();
        
        // Xóa timeout cũ nếu người dùng gõ tiếp
        if (timeoutId) clearTimeout(timeoutId);

        // Đợi 300ms sau khi ngừng gõ mới gọi API
        timeoutId = setTimeout(() => {
            fetchSuggestions(keyword);
        }, 300);
    });

    // Ẩn bảng gợi ý khi click ra ngoài
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !suggestionsBox.contains(e.target)) {
            suggestionsBox.style.display = 'none';
        }
    });

    // Hiện lại bảng gợi ý khi bấm vào ô input (nếu đã có chữ)
    searchInput.addEventListener('focus', function() {
        if (this.value.trim().length >= 2) {
            suggestionsBox.style.display = 'block';
        }
    });
});
</script>