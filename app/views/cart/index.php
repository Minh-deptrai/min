<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Giỏ hàng - NoelBoutique</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Giỏ hàng của tôi</h2>
        <?php if($message): ?>
            <p style="background: #e8f5e9; padding: 10px; border-radius: 5px; color: green;">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php endif; ?>

        <?php if (empty($items)): ?>
            <p>Giỏ hàng trống. <a href="index.php">Tiếp tục mua sắm</a></p>
        <?php else: ?>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid #ddd;">
                        <th style="text-align: left; padding: 10px;">Sản phẩm</th>
                        <th style="text-align: center; padding: 10px;">Giá</th>
                        <th style="text-align: center; padding: 10px;">Số lượng</th>
                        <th style="text-align: right; padding: 10px;">Tổng</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($items as $item): ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 10px;">
                                <a href="product.php?id=<?php echo $item['id']; ?>">
                                    <?php echo htmlspecialchars($item['name']); ?>
                                </a>
                            </td>
                            <td style="text-align: center; padding: 10px;">
                                <?php echo number_format($item['price'], 0, ',', '.'); ?>₫
                            </td>
                            <td style="text-align: center; padding: 10px;">
                                <?php echo $item['qty']; ?>
                            </td>
                            <td style="text-align: right; padding: 10px;">
                                <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>₫
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div style="margin-top: 20px; text-align: right;">
                <h3>Tổng tiền: <?php echo number_format($total, 0, ',', '.'); ?>₫</h3>
            </div>

            <div style="margin-top: 20px;">
                <a href="index.php" class="btn">← Tiếp tục mua sắm</a>
                <a href="checkout.php" class="btn" style="background: green; color: white;">Thanh toán →</a>
            </div>
        <?php endif; ?>
    </div>
    <?php require __DIR__ . '/../partials/footer_contact.php'; ?>
    <?php require __DIR__ . '/../partials/zalo_widget.php'; ?>
</body>
</html>
