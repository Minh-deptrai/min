<?php
/**
 * Cart Controller
 */
class CartController extends Controller {
    public function addToCart() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php');
        }

        $product_id = intval($_POST['product_id'] ?? 0);
        $qty = max(1, intval($_POST['qty'] ?? 1));

        if ($product_id <= 0) {
            $this->redirect('index.php');
        }

        $product_model = new Product();
        $product = $product_model->getById($product_id);

        if (!$product) {
            $this->redirect('index.php');
        }

        if ($qty > $product['stock']) {
            $_SESSION['cart'][$product_id] = $product['stock'];
            $_SESSION['cart_msg'] = 'Số lượng vượt quá tồn kho, đã đặt tối đa.';
            $this->redirect('cart.php');
        }

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (!isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] = 0;
        }

        $_SESSION['cart'][$product_id] += $qty;

        if ($_SESSION['cart'][$product_id] > $product['stock']) {
            $_SESSION['cart'][$product_id] = $product['stock'];
        }

        $this->redirect('cart.php');
    }

    public function viewCart() {
        $cart = $_SESSION['cart'] ?? [];
        $msg = $_SESSION['cart_msg'] ?? '';
        unset($_SESSION['cart_msg']);

        $items = [];
        $total = 0;

        if ($cart) {
            $product_model = new Product();
            $products = $product_model->getByIds(array_keys($cart));

            foreach ($products as $p) {
                $p['qty'] = $cart[$p['id']];
                $p['subtotal'] = $p['qty'] * $p['price'];
                $total += $p['subtotal'];
                $items[] = $p;
            }
        }

        $this->render('cart/index', [
            'items' => $items,
            'total' => $total,
            'message' => $msg
        ]);
    }

    public function removeFromCart() {
        $product_id = intval($_GET['id'] ?? 0);
        if ($product_id > 0 && isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
        }
        $this->redirect('cart.php');
    }

    public function updateCart() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            foreach ($_POST['qty'] ?? [] as $product_id => $qty) {
                $product_id = intval($product_id);
                $qty = max(0, intval($qty));

                if ($qty === 0) {
                    unset($_SESSION['cart'][$product_id]);
                } else {
                    $_SESSION['cart'][$product_id] = $qty;
                }
            }
        }
        $this->redirect('cart.php');
    }

    public function checkout() {
        if (!$this->isLoggedIn()) {
            $this->redirect('login.php');
        }

        $cart = $_SESSION['cart'] ?? [];
        if (!$cart) {
            $this->redirect('cart.php');
        }

        $product_model = new Product();
        $products = $product_model->getByIds(array_keys($cart));

        $items = [];
        $total = 0;
        foreach ($products as $p) {
            $p['qty'] = $cart[$p['id']];
            $p['subtotal'] = $p['qty'] * $p['price'];
            $total += $p['subtotal'];
            $items[] = $p;
        }

        $msg = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $address = $_POST['address'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $payment = $_POST['payment'] ?? '';

            $order_model = new Order();
            $order_id = $order_model->create(
                $this->getCurrentUserId(),
                $name,
                $email,
                $address,
                $phone,
                $total,
                $payment
            );

            foreach ($items as $item) {
                $order_model->addItem($order_id, $item['id'], $item['qty'], $item['price']);
                $product_model->updateStock($item['id'], $item['qty']);
            }

            unset($_SESSION['cart']);
            $msg = 'Đặt hàng thành công, mã đơn: ' . $order_id;
        }

        $this->render('cart/checkout', [
            'items' => $items,
            'total' => $total,
            'message' => $msg
        ]);
    }
}
?>
