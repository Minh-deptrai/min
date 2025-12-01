<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'NoelBoutique'; ?></title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <div class="brand">
                <a href="index.php" style="display: flex; align-items: center; gap: 10px; text-decoration: none; color: inherit;">
                    <img src="uploads/logo.png" alt="NoelBoutique" class="logo-small" style="width: 50px; height: auto;">
                    <div>
                        <h1 style="margin: 0;">NoelBoutique</h1>
                        <p style="margin: 0; font-size: 0.9em;">Quần áo & phụ kiện Giáng Sinh</p>
                    </div>
                </a>
            </div>
            <nav class="nav">
                <a href="index.php">Trang chủ</a>
                <a href="cart.php">Giỏ hàng</a>
                <?php if(isset($_SESSION['user_logged']) && $_SESSION['user_logged']): ?>
                    <a href="profile.php">Xin chào, <?php echo htmlspecialchars($_SESSION['user_name']); ?></a>
                    <a href="wishlist.php">Yêu thích</a>
                    <a href="logout.php">Đăng xuất</a>
                <?php else: ?>
                    <a href="login.php">Đăng nhập</a>
                    <a href="register.php">Đăng ký</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <?php if (isset($include_view) && file_exists(__DIR__ . "/{$include_view}.php")): ?>
        <?php require __DIR__ . "/{$include_view}.php"; ?>
    <?php endif; ?>

    <footer class="site-footer">
        <p>&copy; NoelBoutique - Mùa Giáng Sinh 2025</p>
        <p>Refactored with MVC Architecture</p>
    </footer>
</body>
</html>
