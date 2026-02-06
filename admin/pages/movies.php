<?php
require_once '../../db.php';

// Truy vấn lấy danh sách phim kèm tên các thể loại và cột Tên Khác
$sql = "SELECT p.*, GROUP_CONCAT(t.theloai_name SEPARATOR ', ') as cac_the_loai
        FROM phim p
        LEFT JOIN phim_theloai pt ON p.id = pt.phim_id
        LEFT JOIN theloai t ON pt.theloai_id = t.id
        GROUP BY p.id
        ORDER BY p.id DESC";

$movies = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <h3 style="color: #2c3e50; margin: 0; font-size: 1.4rem;">
        <i class="fas fa-film" style="color: #3498db; margin-right: 10px;"></i> DANH SÁCH PHIM
    </h3>
    <button onclick="loadContent('add_movie')" style="padding: 10px 22px; background: #2ecc71; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; display: flex; align-items: center; gap: 8px; transition: 0.3s; box-shadow: 0 4px 6px rgba(46, 204, 113, 0.2);">
        <i class="fas fa-plus-circle"></i> THÊM PHIM MỚI
    </button>
</div>

<div style="background: white; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid #edf2f7;">
    <table style="width: 100%; border-collapse: collapse; background: white;">
        <thead>
            <tr style="background: #f8fafc; border-bottom: 2px solid #edf2f7;">
                <th style="padding: 15px; text-align: center; width: 60px; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">ID</th>
                <th style="padding: 15px; text-align: left; width: 80px; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">Ảnh</th>
                <th style="padding: 15px; text-align: left; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">Thông tin Phim</th>
                <th style="padding: 15px; text-align: left; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">Thể loại</th>
                <th style="padding: 15px; text-align: left; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">Trạng thái</th>
                <th style="padding: 15px; text-align: right; width: 120px; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">Thao tác</th>
            </tr>
        </thead>
        <tbody>
<tbody>
            <?php foreach($movies as $key => $m): ?> 
            <tr style="border-bottom: 1px solid #f1f5f9; transition: 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                
                <td style="padding: 15px; text-align: center; color: #94a3b8; font-weight: 500;">
                    #<?= $key + 1 ?>
                </td>

                <td style="padding: 15px;">
                    <img src="<?= htmlspecialchars($m['anh_bia']) ?>" 
                         onerror="this.src='https://via.placeholder.com/60x85?text=0'" 
                         style="width: 60px; height: 85px; object-fit: cover; border-radius: 6px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border: 1px solid #e2e8f0;">
                </td>
                <td style="padding: 15px;">
                    <div style="font-weight: 700; font-size: 1.05rem; color: #1e293b; margin-bottom: 4px;"><?= htmlspecialchars($m['ten_phim']) ?></div>
                    
                    <div style="color: #e67e22; font-size: 0.85rem; font-style: italic; margin-bottom: 4px;">
                        <i class="fas fa-language"></i> <?= !empty($m['ten_khac']) ? htmlspecialchars($m['ten_khac']) : '0' ?>
                    </div>
                    
                    <div style="font-size: 0.8rem; color: #64748b;">
                        <span style="margin-right: 10px;"><i class="far fa-calendar-alt"></i> <?= $m['nam_phat_hanh'] ?></span>
                        <span><i class="far fa-eye"></i> <?= number_format($m['luot_xem']) ?></span>
                    </div>
                </td>
                <td style="padding: 15px;">
                    <span style="background: #f1f5f9; color: #475569; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; display: inline-block; border: 1px solid #e2e8f0; font-weight: 500;">
                        <?= htmlspecialchars($m['cac_the_loai'] ?? '0') ?>
                    </span>
                </td>
                <td style="padding: 15px;">
                    <?php if($m['trang_thai'] == 0): ?>
                        <span style="color: #3b82f6; background: #eff6ff; padding: 5px 12px; border-radius: 6px; font-size: 0.8rem; font-weight: 600;">● Đang chiếu</span>
                    <?php elseif($m['trang_thai'] == 1): ?>
                        <span style="color: #10b981; background: #ecfdf5; padding: 5px 12px; border-radius: 6px; font-size: 0.8rem; font-weight: 600;">● Hoàn thành</span>
                    <?php else: ?>
                        <span style="color: #f59e0b; background: #fffbeb; padding: 5px 12px; border-radius: 6px; font-size: 0.8rem; font-weight: 600;">● Sắp chiếu</span>
                    <?php endif; ?>
                </td>
                <td style="padding: 15px; text-align: right;">
                    <div style="display: flex; justify-content: flex-end; gap: 8px;">
                        <button onclick="loadContent('edit_movie', null, <?= $m['id'] ?>)" 
                                style="background: #f1f5f9; border: none; color: #3b82f6; cursor: pointer; width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; transition: 0.3s;" 
                                title="Chỉnh sửa" onmouseover="this.style.background='#dbeafe'" onmouseout="this.style.background='#f1f5f9'">
                            <i class="fas fa-edit"></i>
                        </button>
                        
                        <button onclick="deleteMovie(<?= $m['id'] ?>)" 
                                style="background: #fef2f2; border: none; color: #ef4444; cursor: pointer; width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; transition: 0.3s;" 
                                title="Xóa phim" onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='#fef2f2'">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        </tbody>
    </table>
</div>