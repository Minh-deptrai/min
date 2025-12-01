<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thanh toán - NoelBoutique</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Thanh toán</h2>
        <?php if($message): ?>
            <div style="background: #e8f5e9; padding: 15px; border-radius: 5px; color: green; margin: 20px 0;">
                <p style="margin: 0 0 10px 0;"><strong><?php echo htmlspecialchars($message); ?></strong></p>
                <p style="margin: 0;"><a href="index.php">Về trang chủ</a></p>
            </div>
        <?php else: ?>
            <h3>Đơn hàng</h3>
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
                <thead>
                    <tr style="border-bottom: 2px solid #ddd;">
                        <th style="text-align: left; padding: 10px;">Sản phẩm</th>
                        <th style="text-align: center; padding: 10px;">Số lượng</th>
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
                                <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>₫
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <p style="text-align: right; font-size: 1.2em; font-weight: bold;">
                <strong>Tổng: <?php echo number_format($total, 0, ',', '.'); ?>₫</strong>
            </p>

            <form method="post" class="form" style="max-width: 500px; margin-top: 20px;">
                <label>
                    Tên khách hàng
                    <input type="text" name="name" required>
                </label>
                <label>
                    Email
                    <input type="email" name="email" required>
                </label>
                <label>
                    Địa chỉ
                    <textarea name="address" rows="4" required></textarea>
                </label>
                <label>
                    Điện thoại
                    <input type="text" name="phone" required>
                </label>
                <label>
                    Phương thức thanh toán
                    <select name="payment">
                        <option>COD - Thanh toán khi nhận hàng</option>
                        <option>Chuyển khoản ngân hàng</option>
                    </select>
                </label>
                <button class="btn" type="submit" style="background: green; color: white; width: 100%;">Xác nhận thanh toán</button>
            </form>
        <?php endif; ?>
    </div>
    <?php require __DIR__ . '/../partials/footer_contact.php'; ?>
    <?php require __DIR__ . '/../partials/zalo_widget.php'; ?>
</body>
</html>
