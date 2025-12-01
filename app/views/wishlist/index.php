<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Wishlist - NoelBoutique</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Danh sách yêu thích của tôi</h2>
        <div class="products-grid">
            <?php if(empty($items)): ?>
                <p>Bạn chưa yêu thích sản phẩm nào. <a href="index.php">Khám phá sản phẩm</a></p>
            <?php else: ?>
                <?php foreach($items as $p): ?>
                    <article class="card">
                        <div class="thumb">
                            <?php if($p['image'] && file_exists('uploads/'.$p['image'])): ?>
                                <img src="uploads/<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
                            <?php else: ?>
                                <div class="noimg">No image</div>
                            <?php endif; ?>
                        </div>
                        <div class="info">
                            <h3><?php echo htmlspecialchars($p['name']); ?></h3>
                            <p class="price"><?php echo number_format($p['price'], 0, ',', '.'); ?>₫</p>
                            <p><?php echo nl2br(htmlspecialchars($p['description'])); ?></p>
                            <p>Kho: <?php echo intval($p['stock']); ?></p>
                            <form method="post" action="add_to_cart.php" style="display: inline;">
                                <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                                <input type="number" name="qty" value="1" min="1" max="<?php echo intval($p['stock']); ?>" style="width:60px">
                                <button class="btn" type="submit">Thêm vào giỏ</button>
                            </form>
                            <a class="btn" href="product.php?id=<?php echo $p['id']; ?>">Xem chi tiết</a>
                            <a class="btn" href="wishlist.php?product=<?php echo $p['id']; ?>" style="background: #ff6b6b; color: white;">Bỏ yêu thích</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <?php require __DIR__ . '/../partials/footer_contact.php'; ?>
    <?php require __DIR__ . '/../partials/zalo_widget.php'; ?>
</body>
</html>
