<?php
/**
 * Rating Controller
 */
class RatingController extends Controller {
    public function add() {
        if (!$this->isLoggedIn()) {
            $this->redirect('login.php');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('index.php');
        }

        $product_id = intval($_POST['product_id'] ?? 0);
        $rating = intval($_POST['rating'] ?? 0);
        $comment = $_POST['comment'] ?? '';

        if ($product_id <= 0 || $rating < 1 || $rating > 5) {
            $this->redirect('index.php');
        }

        $rating_model = new Rating();
        $rating_model->add($this->getCurrentUserId(), $product_id, $rating, $comment);

        $this->redirect("product.php?id={$product_id}");
    }
}
?>
