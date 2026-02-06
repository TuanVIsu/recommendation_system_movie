<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
// Kiểm tra quyền truy cập (file này bạn tự tạo hoặc xóa dòng này nếu chưa cần)
if (file_exists('admin_check.php')) { require_once 'admin_check.php'; }
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản trị Hệ thống - HH3D</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root { --sidebar-width: 260px; --primary-color: #3498db; --dark-bg: #2c3e50; --light-bg: #f8f9fa; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: var(--light-bg); display: flex; }

        /* Sidebar */
        .sidebar { width: var(--sidebar-width); background: var(--dark-bg); color: white; height: 100vh; position: fixed; transition: 0.3s; z-index: 100; }
        .sidebar-brand { padding: 25px; text-align: center; font-size: 1.5rem; font-weight: bold; border-bottom: 1px solid #34495e; color: var(--primary-color); }
        .sidebar-menu { list-style: none; padding: 10px 0; }
        .sidebar-menu li { padding: 15px 25px; cursor: pointer; transition: 0.3s; display: flex; align-items: center; gap: 10px; color: #bdc3c7; }
        .sidebar-menu li:hover, .sidebar-menu li.active { background: #34495e; color: white; border-left: 4px solid var(--primary-color); }
        .sidebar-menu li i { width: 20px; }

        /* Main Content */
        .main-wrapper { margin-left: var(--sidebar-width); width: calc(100% - var(--sidebar-width)); min-height: 100vh; display: flex; flex-direction: column; }
        .header { background: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 99; }
        .user-info { display: flex; align-items: center; gap: 10px; }
        .user-info strong { color: #2c3e50; }
        .badge { padding: 4px 8px; background: #e74c3c; color: white; border-radius: 4px; font-size: 0.7rem; }

        #content-area { padding: 30px; flex: 1; }
        #content-area.loading { opacity: 0.6; pointer-events: none; transition: 0.2s; }

        /* CSS dùng chung cho các trang con (Stats, Table) */
        .card-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-box { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); border-bottom: 4px solid var(--primary-color); }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f1f2f6; color: #7f8c8d; font-size: 0.9rem; text-transform: uppercase; font-weight: 600; }
        tr:hover { background-color: #f8f9fa; }
        
        /* Form Styles */
        input[type="text"], input[type="number"], select, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-family: inherit; margin-top: 5px; }
        input:focus, select:focus, textarea:focus { border-color: var(--primary-color); outline: none; }
        button { cursor: pointer; transition: 0.2s; }
        button:active { transform: scale(0.98); }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand"><i class="fas fa-shield-alt"></i> HH3D ADMIN</div>
    <ul class="sidebar-menu">
        <li class="active" onclick="loadContent('dashboard', this)"><i class="fas fa-chart-line"></i> Tổng quan</li>
        <li onclick="loadContent('users', this)"><i class="fas fa-user-friends"></i> Thành viên</li>
        <li onclick="loadContent('movies', this)"><i class="fas fa-film"></i> Quản lý Phim</li>
        <li onclick="window.open('../trangchu.php', '_blank')"><i class="fas fa-external-link-alt"></i> Xem Website</li>
        <li onclick="location.href='../logout.php'" style="color: #e74c3c;"><i class="fas fa-sign-out-alt"></i> Đăng xuất</li>
    </ul>
</div>

<div class="main-wrapper">
    <div class="header">
        <h2 style="color: #2c3e50; font-size: 1.2rem;">Hệ thống Quản trị Nội dung</h2>
        <div class="user-info">
            <i class="fas fa-bell" style="color: #95a5a6; cursor: pointer;"></i>
            <div style="text-align: right; line-height: 1.2;">
                <strong style="display: block;"><?= htmlspecialchars($_SESSION['user']['full_name'] ?? 'Admin') ?></strong>
                <span class="badge">Quản trị viên</span>
            </div>
            <img src="<?= $_SESSION['user']['avatar_url'] ?? 'https://ui-avatars.com/api/?name=Admin' ?>" alt="Avatar" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
        </div>
    </div>

    <div id="content-area">
        </div>
</div>

<script>
// Tự động tải Dashboard khi vào trang
window.onload = function() {
    loadContent('dashboard');
};

// Hàm tải nội dung trang con (AJAX)
function loadContent(page, element = null, id = null) {
    const area = document.getElementById('content-area');
    area.innerHTML = '<div style="text-align:center; padding:50px;"><i class="fas fa-spinner fa-spin fa-2x"></i></div>'; // Loading icon
    
    let url = `pages/${page}.php`;
    if (id) url += `?id=${id}`; 

    fetch(url)
    .then(response => {
        if (!response.ok) throw new Error('Không thể tải trang (404/500).');
        return response.text();
    })
    .then(html => {
        area.innerHTML = html;
        // Cập nhật class active cho menu
        if (element) {
            document.querySelectorAll('.sidebar-menu li').forEach(li => li.classList.remove('active'));
            element.classList.add('active');
        }
    })
    .catch(err => {
        area.innerHTML = `<div style="color:red; text-align:center; padding:20px;">
                            <h3><i class="fas fa-exclamation-triangle"></i> Lỗi tải trang</h3>
                            <p>${err.message}</p>
                          </div>`;
    });
}

// --- HÀM XỬ LÝ QUAN TRỌNG: THÊM PHIM MỚI ---
function handleAddMovie(e) {
    e.preventDefault(); // Ngăn chặn reload trang
    
    const form = e.target;
    const formData = new FormData(form);
    const btn = form.querySelector('button[type="submit"]');
    const originalText = btn.innerText;

    // Hiệu ứng UX: Disable nút khi đang gửi
    btn.innerText = "Đang lưu...";
    btn.disabled = true;

    fetch('api/api_add_movie.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success') {
            alert(data.message);
            loadContent('movies'); // Quay lại danh sách phim ngay lập tức
        } else {
            alert('Lỗi: ' + data.message);
            btn.innerText = originalText;
            btn.disabled = false;
        }
    })
    .catch(err => {
        console.error(err);
        alert('Lỗi kết nối máy chủ.');
        btn.innerText = originalText;
        btn.disabled = false;
    });
    
    return false;
}

// Hàm xử lý Sửa phim
function handleEditMovie(e) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);
    const btn = form.querySelector('button[type="submit"]');
    const originalText = btn.innerText;

    btn.innerText = "Đang cập nhật...";
    btn.disabled = true;

    fetch('api/api_edit_movie.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success') {
            alert(data.message);
            loadContent('movies'); 
        } else {
            alert('Lỗi: ' + data.message);
            btn.innerText = originalText;
            btn.disabled = false;
        }
    })
    .catch(err => {
        alert('Lỗi kết nối server.');
        btn.innerText = originalText;
        btn.disabled = false;
    });
    return false;
}

// Hàm xử lý Xóa phim
function deleteMovie(id) {
    if (confirm('CẢNH BÁO: Bạn có chắc chắn muốn xóa phim này không? Hành động này không thể hoàn tác.')) {
        const formData = new FormData();
        formData.append('id', id);

        fetch('api/api_delete_movie.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                alert(data.message);
                loadContent('movies'); // Tải lại danh sách
            } else {
                alert('Lỗi: ' + data.message);
            }
        })
        .catch(err => alert('Lỗi kết nối server.'));
    }
}
</script>

</body>
</html>

