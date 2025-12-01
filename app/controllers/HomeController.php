<?php
/**
 * Home Controller
 */
class HomeController extends Controller {
    public function index() {
        $cat = intval($_GET['cat'] ?? 0);
        $sort = $_GET['sort'] ?? '';
        $q = $_GET['q'] ?? '';

        $product_model = new Product();
        $category_model = new Category();

        $products = $product_model->getAll($cat, $sort, $q);
        $categories = $category_model->getAll();

        $this->render('home/index', [
            'products' => $products,
            'categories' => $categories,
            'current_cat' => $cat,
            'current_sort' => $sort,
            'search_query' => $q
        ]);
    }

    public function product() {
        $id = intval($_GET['id'] ?? 0);
        if ($id <= 0) {
            $this->redirect('index.php');
        }

        $product_model = new Product();
        $rating_model = new Rating();
        $wishlist_model = new Wishlist();

        $product = $product_model->getById($id);
        if (!$product) {
            $this->redirect('index.php');
        }

        $ratings = $rating_model->getByProductId($id);
        $avg_rating = $rating_model->getAverageRating($id);
        $in_wishlist = false;

        if ($this->isLoggedIn()) {
            $in_wishlist = $wishlist_model->exists($this->getCurrentUserId(), $id);
        }

        $this->render('product/detail', [
            'product' => $product,
            'ratings' => $ratings,
            'avg_rating' => $avg_rating,
            'in_wishlist' => $in_wishlist
        ]);
    }
}
?>
