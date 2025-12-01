<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($product['name']); ?> - NoelBoutique</title>
    <link rel="stylesheet" href="public/css/style.css">
    <style>
        .product-detail { display: flex; gap: 30px; margin: 20px 0; }
        .product-image { flex: 1; }
        .product-image img { width: 100%; max-width: 400px; }
        .product-info { flex: 1; }
        .product-info h1 { margin-top: 0; }
        .ratings { margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd; }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php">← Quay lại</a>

        <div class="product-detail">
            <div class="product-image">
                <?php
                $imgPath = 'uploads/' . $product['image'];
                if ($product['image'] && file_exists($imgPath)): ?>
                    <img src="<?php echo $imgPath; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <?php else: ?>
                    <div class="noimg" style="width: 100%; height: 400px;">No image</div>
                <?php endif; ?>
            </div>

            <div class="product-info">
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <p class="price" style="font-size: 2em; color: #d32f2f; margin: 20px 0;">
                    <?php echo number_format($product['price'], 0, ',', '.'); ?>₫
                </p>

                <p><strong>Danh mục:</strong> <?php echo htmlspecialchars($product['category_name'] ?? 'N/A'); ?></p>
                <p><strong>Kích cỡ:</strong> <?php echo htmlspecialchars($product['size']); ?></p>
                <p><strong>Màu sắc:</strong> <?php echo htmlspecialchars($product['color']); ?></p>
                <p><strong>Tồn kho:</strong> <?php echo intval($product['stock']); ?> sản phẩm</p>

                <p style="line-height: 1.6;">
                    <strong>Mô tả:</strong><br>
                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                </p>

                <form method="post" action="add_to_cart.php" style="margin: 20px 0;">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <label>
                        Số lượng:
                        <input type="number" name="qty" value="1" min="1" max="<?php echo intval($product['stock']); ?>" style="width: 80px;">
                    </label>
                    <button class="btn" type="submit" style="background: #4CAF50; color: white; margin-top: 10px;">
                        🛒 Thêm vào giỏ hàng
                    </button>
                </form>

                <?php if(isset($_SESSION['user_logged']) && $_SESSION['user_logged']): ?>
                    <a href="wishlist.php?product=<?php echo $product['id']; ?>" class="btn" style="background: #ff6b6b; color: white;">
                        <?php echo $in_wishlist ? '❤️ Bỏ khỏi yêu thích' : '🤍 Thêm vào yêu thích'; ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Ratings Section -->
        <div class="ratings">
            <h3>Đánh giá</h3>
            
            <?php if($avg_rating): ?>
                <p>
                    <strong>Trung bình:</strong> 
                    ⭐ <?php echo round($avg_rating['avg_rating'], 1); ?>/5 
                    (<?php echo $avg_rating['count']; ?> đánh giá)
                </p>
            <?php endif; ?>

            <?php if(isset($_SESSION['user_logged']) && $_SESSION['user_logged']): ?>
                <hr>
                <h4>Để lại đánh giá của bạn</h4>
                <form method="post" action="add_rating.php">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <label>
                        Đánh giá:
                        <select name="rating" required>
                            <option value="">Chọn rating...</option>
                            <option value="1">⭐ 1 - Tệ</option>
                            <option value="2">⭐⭐ 2 - Không tốt</option>
                            <option value="3">⭐⭐⭐ 3 - Bình thường</option>
                            <option value="4">⭐⭐⭐⭐ 4 - Tốt</option>
                            <option value="5">⭐⭐⭐⭐⭐ 5 - Rất tốt</option>
                        </select>
                    </label>
                    <label>
                        Bình luận:
                        <textarea name="comment" rows="4"></textarea>
                    </label>
                    <button class="btn" type="submit">Gửi đánh giá</button>
                </form>
                <hr>
            <?php endif; ?>

            <?php if(!empty($ratings)): ?>
                <h4>Các đánh giá khác</h4>
                <?php foreach($ratings as $r): ?>
                    <div style="margin: 15px 0; padding: 10px; background: #f9f9f9; border-radius: 5px;">
                        <p><strong><?php echo htmlspecialchars($r['username']); ?></strong></p>
                        <p>⭐ <?php echo $r['rating']; ?>/5</p>
                        <p><?php echo nl2br(htmlspecialchars($r['comment'])); ?></p>
                        <small style="color: #999;">
                            <?php echo date('d/m/Y H:i', strtotime($r['created_at'])); ?>
                        </small>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Chưa có đánh giá nào.</p>
            <?php endif; ?>
        </div>
    </div>
    <?php require __DIR__ . '/../partials/footer_contact.php'; ?>
    <?php require __DIR__ . '/../partials/zalo_widget.php'; ?>
</body>
</html>
