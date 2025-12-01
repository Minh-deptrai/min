<?php
// This is handled by the view rendering
$page_title = 'NoelBoutique - Quần áo Giáng Sinh';
$include_view = null; // no separate include needed
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link rel="stylesheet" href="public/css/style.css">
    <style>
    /* =================== HERO VIDEO & OVERLAY =================== */
    .hero-video { width:100%; height:90vh; position:relative; overflow:hidden; }
    .hero-video .video-container { width:100%; height:100%; position:relative; }
    .hero-video video { width:100%; height:100%; object-fit:cover; filter:brightness(60%); position:absolute; top:0; left:0; z-index:0; }
    .hero-video .video-overlay { position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); z-index:1; text-align:center; color:#fff; text-shadow: 0 4px 20px rgba(0,0,0,0.9); padding:0 16px; }
    .hero-video .video-overlay h1 { font-size:4rem; font-weight:700; line-height:1.2; margin:0; }
    .hero-video .video-overlay .line1 { display:block; color:#ffefc0; text-shadow: 2px 2px 10px rgba(0,0,0,0.7); margin-bottom:12px; }
    .hero-video .video-overlay .line2 { display:block; color:#fff; text-shadow: 2px 2px 10px rgba(0,0,0,0.7); }

    /* Sản phẩm hover effect */
    .products-grid .card:hover { transform: translateY(-5px); box-shadow:0 10px 20px rgba(0,0,0,0.15); transition: all 0.3s ease; }
    </style>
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
        <form method="get" class="search">
            <input type="text" name="q" placeholder="Tìm kiếm..." value="<?php echo htmlspecialchars($search_query); ?>">
            <select name="cat">
                <option value="0">Tất cả danh mục</option>
                <?php foreach($categories as $c): ?>
                    <option value="<?php echo $c['id']; ?>" <?php if($current_cat == $c['id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($c['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <select name="sort">
                <option value="">Mặc định</option>
                <option value="price_asc" <?php if($current_sort === 'price_asc') echo 'selected'; ?>>Giá: Thấp → Cao</option>
                <option value="price_desc" <?php if($current_sort === 'price_desc') echo 'selected'; ?>>Giá: Cao → Thấp</option>
            </select>
            <button type="submit">Tìm</button>
        </form>
    </header>

    <!-- HERO VIDEO -->
    <section class="hero-video">
        <div class="video-container">
            <video autoplay muted loop playsinline>
                <source src="uploads/meo.mp4" type="video/mp4">
            </video>
            <div class="video-overlay">
                <h1>
                    <span class="line1">🎄 NoelBoutique 🎅</span>
                    <span class="line2">Merry Christmas</span>
                </h1>
                <p>Khám phá bộ sưu tập Giáng Sinh 2025</p>
            </div>
        </div>
    </section>

    <main class="container">
        <section class="products-grid">
            <?php if (count($products) === 0): ?>
                <p>Không có sản phẩm nào.</p>
            <?php endif; ?>
            <?php foreach ($products as $p): ?>
                <article class="card">
                    <div class="thumb">
                        <?php
                        $imgPath = 'uploads/' . $p['image'];
                        if ($p['image'] && file_exists($imgPath)): ?>
                            <img src="<?php echo $imgPath; ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
                        <?php else: ?>
                            <div class="noimg">No image</div>
                            <?php if($p['image']): ?>
                                <p style="color:red;font-size:12px;">Không tìm thấy: <?php echo htmlspecialchars($p['image']); ?></p>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    <div class="info">
                        <h3><?php echo htmlspecialchars($p['name']); ?></h3>
                        <p class="price"><?php echo number_format($p['price'],0,',','.'); ?>₫</p>
                        <p><?php echo nl2br(htmlspecialchars($p['description'])); ?></p>
                        <p>Kho: <?php echo intval($p['stock']); ?></p>
                        <form method="post" action="add_to_cart.php">
                            <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                            <input type="number" name="qty" value="1" min="1" max="<?php echo intval($p['stock']); ?>" style="width:60px">
                            <button class="btn" type="submit">Thêm vào giỏ</button>
                            <a class="btn" href="product.php?id=<?php echo $p['id']; ?>">Xem chi tiết</a>
                            <?php if(isset($_SESSION['user_logged']) && $_SESSION['user_logged']): ?>
                                <a class="btn" href="wishlist.php?product=<?php echo $p['id']; ?>">Yêu thích</a>
                            <?php endif; ?>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    </main>

        <?php require __DIR__ . '/../partials/footer_contact.php'; ?>
        <?php require __DIR__ . '/../partials/zalo_widget.php'; ?>
</body>
</html>
