# NoelBoutique - MVC Refactored

## Cấu trúc dự án (MVC Architecture)

Dự án đã được refactor từ structure cũ (tất cả files PHP ở root) sang **Model-View-Controller (MVC)** architecture.

### Cấu trúc thư mục:

```
shop_noel/
├── app/
│   ├── models/              # Models - Xử lý logic Database
│   │   ├── Model.php       # Base Model class
│   │   ├── User.php
│   │   ├── Product.php
│   │   ├── Category.php
│   │   ├── Order.php
│   │   ├── Wishlist.php
│   │   └── Rating.php
│   │
│   ├── controllers/         # Controllers - Xử lý logic và điều hướng
│   │   ├── Controller.php  # Base Controller class
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   ├── CartController.php
│   │   ├── UserController.php
│   │   ├── WishlistController.php
│   │   └── RatingController.php
│   │
│   └── views/              # Views - Giao diện HTML
│       ├── layouts/        # Layout chung
│       ├── home/           # Home page views
│       ├── auth/           # Login/Register views
│       ├── cart/           # Cart/Checkout views
│       ├── product/        # Product detail views
│       ├── user/           # User profile/orders views
│       └── wishlist/       # Wishlist views
│
├── config/
│   └── database.php        # Database configuration
│
├── public/                 # Static files
│   ├── css/
│   ├── js/
│   └── images/
│
├── uploads/               # Uploaded images
│   ├── logo.png
│   ├── 1.webp ... 7.webp
│   └── meo.mp4
│
├── index.php              # Entry point (trang chủ)
├── login.php
├── register.php
├── logout.php
├── product.php
├── cart.php
├── checkout.php
├── profile.php
├── orders.php
├── order-detail.php
├── wishlist.php
├── wishlist_view.php
├── add_to_cart.php
├── add_rating.php
├── connect.php            # (Có thể xóa - cũ)
└── README.md
```

## Nguyên tắc MVC

### 1. **Model (app/models/)**
- Xử lý tất cả logic liên quan đến Database
- Mỗi entity (User, Product, Order...) có một Model class riêng
- Các method: `getAll()`, `getById()`, `create()`, `update()`, `delete()`

```php
// Ví dụ sử dụng Model
$product = new Product();
$products = $product->getAll($cat, $sort, $search);
```

### 2. **Controller (app/controllers/)**
- Nhận request từ user
- Gọi Model để lấy/lưu dữ liệu
- Xử lý logic business
- Truyền dữ liệu cho View

```php
// Ví dụ Controller
class ProductController extends Controller {
    public function detail() {
        $product_model = new Product();
        $product = $product_model->getById($id);
        $this->render('product/detail', ['product' => $product]);
    }
}
```

### 3. **View (app/views/)**
- Chỉ chứa HTML/CSS để hiển thị dữ liệu
- Không có logic phức tạp
- Nhận dữ liệu từ Controller

```html
<!-- View nhận dữ liệu từ Controller -->
<h1><?php echo $product['name']; ?></h1>
<p><?php echo number_format($product['price']); ?>₫</p>
```

## Lợi ích của MVC

✅ **Code dễ bảo trì**: Mỗi phần có trách nhiệm riêng
✅ **Tái sử dụng code**: Models và Controllers có thể dùng lại
✅ **Dễ test**: Có thể test logic riêng từng phần
✅ **Mở rộng**: Thêm tính năng không ảnh hưởng phần cũ
✅ **Collaboration**: Nhiều developer làm việc cùng lúc

## Backward Compatibility

Tất cả file entry point cũ (index.php, login.php...) vẫn hoạt động bình thường:
- `index.php` → trang chủ
- `login.php` → đăng nhập
- `register.php` → đăng ký
- `product.php?id=X` → chi tiết sản phẩm
- v.v...

Chúng giờ chỉ là wrapper gọi Controllers thích hợp.

## Thêm tính năng mới - Best Practice

Để thêm tính năng mới (ví dụ: Review sản phẩm):

### 1. Tạo Model (app/models/Review.php)
```php
class Review extends Model {
    public function add($user_id, $product_id, $text) { ... }
    public function getByProduct($product_id) { ... }
}
```

### 2. Tạo Controller method
```php
class ProductController extends Controller {
    public function addReview() {
        $review_model = new Review();
        $review_model->add($user_id, $product_id, $text);
        $this->redirect('product.php?id=' . $product_id);
    }
}
```

### 3. Tạo hoặc update View
```html
<!-- app/views/product/review-form.php -->
<form method="post" action="add_review.php">
    <textarea name="text"></textarea>
    <button type="submit">Gửi đánh giá</button>
</form>
```

## Cấu hình Database

File: `config/database.php`

```php
private $db_host = 'localhost:3307';  // Đổi port nếu cần
private $db_user = 'root';
private $db_pass = '';                // Thêm password nếu có
private $db_name = 'shop_noel';
```

## Chạy ứng dụng

1. Đảm bảo XAMPP/MySQL đang chạy
2. Database `shop_noel` đã được tạo (chạy `create_db_full.sql`)
3. Truy cập: `http://localhost/shop_noel/`

## File quan trọng giữ lại

- `connect.php` - (Cũ, nhưng kept for compatibility)
- `style.css` - CSS styling (đặt ở public/css/)
- `create_db_full.sql` - Database schema

## Refactored Date: 29/11/2025

Tất cả code đã được kiểm tra bảo đảm functionality không thay đổi, chỉ cải thiện structure.
