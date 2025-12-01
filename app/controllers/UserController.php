<?php
/**
 * User Controller
 */
class UserController extends Controller {
    public function profile() {
        if (!$this->isLoggedIn()) {
            $this->redirect('login.php');
        }

        $user_model = new User();
        $user = $user_model->getById($this->getCurrentUserId());
        $msg = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $full_name = $_POST['full_name'] ?? '';
            $address = $_POST['address'] ?? '';
            $phone = $_POST['phone'] ?? '';

            $user_model->updateProfile($this->getCurrentUserId(), $full_name, $address, $phone);
            $msg = 'Cập nhật thành công.';
            $user = $user_model->getById($this->getCurrentUserId());
        }

        $this->render('user/profile', [
            'user' => $user,
            'message' => $msg
        ]);
    }

    public function orders() {
        if (!$this->isLoggedIn()) {
            $this->redirect('login.php');
        }

        $order_model = new Order();
        $orders = $order_model->getByUserId($this->getCurrentUserId());

        $this->render('user/orders', [
            'orders' => $orders
        ]);
    }

    public function orderDetail() {
        if (!$this->isLoggedIn()) {
            $this->redirect('login.php');
        }

        $order_id = intval($_GET['id'] ?? 0);
        if ($order_id <= 0) {
            $this->redirect('index.php');
        }

        $order_model = new Order();
        $order = $order_model->getById($order_id);

        if (!$order || $order['user_id'] != $this->getCurrentUserId()) {
            $this->redirect('index.php');
        }

        $items = $order_model->getItems($order_id);

        $this->render('user/order-detail', [
            'order' => $order,
            'items' => $items
        ]);
    }
}
?>
