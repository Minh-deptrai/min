<?php
/**
 * Wishlist Controller
 */
class WishlistController extends Controller {
    public function toggle() {
        if (!$this->isLoggedIn()) {
            $this->redirect('login.php');
        }

        $product_id = intval($_GET['product'] ?? 0);
        if ($product_id <= 0) {
            $this->redirect('index.php');
        }

        $wishlist_model = new Wishlist();
        $wishlist_model->add($this->getCurrentUserId(), $product_id);

        $this->redirect('wishlist.php');
    }

    public function view() {
        if (!$this->isLoggedIn()) {
            $this->redirect('login.php');
        }

        $wishlist_model = new Wishlist();
        $items = $wishlist_model->getByUserId($this->getCurrentUserId());

        $this->render('wishlist/index', [
            'items' => $items
        ]);
    }
}
?>
