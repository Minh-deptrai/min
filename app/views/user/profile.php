<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hồ sơ - NoelBoutique</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="container" style="max-width: 600px;">
        <h2>Hồ sơ của tôi</h2>
        <?php if($message): ?>
            <p style="background: #e8f5e9; padding: 10px; border-radius: 5px; color: green;">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php endif; ?>
        
        <form method="post" class="form">
            <label>
                Tên đầy đủ
                <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>">
            </label>
            <label>
                Điện thoại
                <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
            </label>
            <label>
                Địa chỉ
                <textarea name="address" rows="4"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
            </label>
            <button class="btn" type="submit" style="background: green; color: white; width: 100%;">Lưu thay đổi</button>
        </form>

        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd;">
            <p><a href="orders.php">📦 Xem đơn hàng của tôi</a></p>
            <p><a href="wishlist.php">❤️ Xem danh sách yêu thích</a></p>
            <p><a href="logout.php">Đăng xuất</a></p>
        </div>
    </div>
    <?php require __DIR__ . '/../partials/footer_contact.php'; ?>
    <?php require __DIR__ . '/../partials/zalo_widget.php'; ?>
</body>
</html>
