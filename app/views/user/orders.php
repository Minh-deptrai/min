<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đơn hàng của tôi - NoelBoutique</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Đơn hàng của tôi</h2>
        
        <?php if(empty($orders)): ?>
            <p>Bạn chưa có đơn hàng nào. <a href="index.php">Tiếp tục mua sắm</a></p>
        <?php else: ?>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #ddd;">
                        <th style="text-align: left; padding: 10px;">Mã đơn</th>
                        <th style="text-align: left; padding: 10px;">Ngày</th>
                        <th style="text-align: left; padding: 10px;">Tổng tiền</th>
                        <th style="text-align: left; padding: 10px;">Trạng thái</th>
                        <th style="text-align: left; padding: 10px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($orders as $order): ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 10px;">
                                #<?php echo $order['id']; ?>
                            </td>
                            <td style="padding: 10px;">
                                <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?>
                            </td>
                            <td style="padding: 10px;">
                                <?php echo number_format($order['total'], 0, ',', '.'); ?>₫
                            </td>
                            <td style="padding: 10px;">
                                <span style="background: #e3f2fd; padding: 5px 10px; border-radius: 3px;">
                                    <?php echo htmlspecialchars($order['status']); ?>
                                </span>
                            </td>
                            <td style="padding: 10px;">
                                <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="btn" style="font-size: 0.9em;">Chi tiết</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <div style="margin-top: 20px;">
            <a href="profile.php">← Quay lại hồ sơ</a>
        </div>
    </div>
    <?php require __DIR__ . '/../partials/footer_contact.php'; ?>
    <?php require __DIR__ . '/../partials/zalo_widget.php'; ?>
</body>
</html>
