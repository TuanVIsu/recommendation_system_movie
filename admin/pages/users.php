<?php
require_once '../../db.php';
$users = $conn->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h3>Quản lý Thành viên</h3>
    <button style="padding: 10px 20px; background: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer;">
        <i class="fas fa-plus"></i> Thêm thủ công
    </button>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên / Email</th>
            <th>Quyền</th>
            <th>Provider</th>
            <th>Ngày tạo</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($users as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td>
                <b><?= htmlspecialchars($u['full_name']) ?></b><br>
                <small><?= htmlspecialchars($u['email']) ?></small>
            </td>
            <td><?= ($u['role'] == 0) ? '<b style="color:red">Admin</b>' : 'Member' ?></td>
            <td><span style="background: #eee; padding: 2px 6px; border-radius: 3px;"><?= $u['auth_provider'] ?></span></td>
            <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
            <td>
                <button title="Sửa" style="color: #3498db; background: none; border: none;"><i class="fas fa-edit"></i></button>
                <button title="Khóa" style="color: #f39c12; background: none; border: none;"><i class="fas fa-lock"></i></button>
                <button title="Xóa" style="color: #e74c3c; background: none; border: none;"><i class="fas fa-trash"></i></button>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>