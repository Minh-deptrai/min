<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Chi tiết đơn hàng - NoelBoutique</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Chi tiết đơn hàng #<?php echo $order['id']; ?></h2>

        <div style="background: #f5f5f5; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <p><strong>Ngày đặt:</strong> <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></p>
            <p><strong>Trạng thái:</strong> <?php echo htmlspecialchars($order['status']); ?></p>
            <p><strong>Phương thức thanh toán:</strong> <?php echo htmlspecialchars($order['payment_method']); ?></p>
        </div>

        <div style="background: #f5f5f5; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <h3 style="margin-top: 0;">Thông tin giao hàng</h3>
            <p><strong>Tên:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($order['customer_email']); ?></p>
            <p><strong>Điện thoại:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
            <p><strong>Địa chỉ:</strong> <?php echo nl2br(htmlspecialchars($order['address'])); ?></p>
        </div>

        <h3>Sản phẩm trong đơn hàng</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #ddd;">
                    <th style="text-align: left; padding: 10px;">Sản phẩm</th>
                    <th style="text-align: center; padding: 10px;">Số lượng</th>
                    <th style="text-align: right; padding: 10px;">Giá</th>
                    <th style="text-align: right; padding: 10px;">Tổng</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($items as $item): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 10px;">
                            <?php echo htmlspecialchars($item['name']); ?>
                        </td>
                        <td style="text-align: center; padding: 10px;">
                            <?php echo $item['qty']; ?>
                        </td>
                        <td style="text-align: right; padding: 10px;">
                            <?php echo number_format($item['price'], 0, ',', '.'); ?>₫
                        </td>
                        <td style="text-align: right; padding: 10px;">
                            <?php echo number_format($item['qty'] * $item['price'], 0, ',', '.'); ?>₫
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="text-align: right; margin-top: 20px; font-size: 1.2em;">
            <p><strong>Tổng tiền: <?php echo number_format($order['total'], 0, ',', '.'); ?>₫</strong></p>
        </div>

        <div style="margin-top: 20px;">
            <a href="orders.php">← Quay lại danh sách đơn hàng</a>
        </div>
    </div>
    <?php require __DIR__ . '/../partials/footer_contact.php'; ?>
    <?php require __DIR__ . '/../partials/zalo_widget.php'; ?>
</body>
</html>
