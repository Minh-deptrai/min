<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập - NoelBoutique</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="container" style="max-width: 400px; margin: 50px auto;">
        <h2>Đăng nhập</h2>
        <?php if($error): ?>
            <p class="error" style="color: red; background: #ffe0e0; padding: 10px; border-radius: 5px;">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>
        <form method="post" class="form">
            <label>
                Username hoặc Email
                <input type="text" name="username" required>
            </label>
            <label>
                Password
                <input type="password" name="password" required>
            </label>
            <button class="btn" type="submit">Đăng nhập</button>
        </form>
        <p>Chưa có tài khoản? <a href="register.php">Đăng ký</a></p>
        <p><a href="index.php">← Về trang chủ</a></p>
    </div>
    <?php require __DIR__ . '/../partials/footer_contact.php'; ?>
    <?php require __DIR__ . '/../partials/zalo_widget.php'; ?>
</body>
</html>
