<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng ký - NoelBoutique</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="container" style="max-width: 400px; margin: 50px auto;">
        <h2>Đăng ký</h2>
        <?php if($error): ?>
            <p class="error" style="color: red; background: #ffe0e0; padding: 10px; border-radius: 5px;">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>
        <form method="post" class="form">
            <label>
                Username
                <input type="text" name="username" required>
            </label>
            <label>
                Email
                <input type="email" name="email" required>
            </label>
            <label>
                Password
                <input type="password" name="password" required>
            </label>
            <button class="btn" type="submit">Đăng ký</button>
        </form>
        <p>Đã có tài khoản? <a href="login.php">Đăng nhập</a></p>
        <p><a href="index.php">← Về trang chủ</a></p>
    </div>
    <?php require __DIR__ . '/../partials/footer_contact.php'; ?>
    <?php require __DIR__ . '/../partials/zalo_widget.php'; ?>
</body>
</html>
