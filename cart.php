<?php
$page_title = 'Shopping Cart - All In Packaging Solution';
require_once __DIR__ . '/includes/functions.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['remove_id'])) {
        $product_id = (int) $_POST['remove_id'];
        unset($_SESSION['cart'][$product_id]);
        header('Location: /cart.php');
        exit;
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $product_id = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;
        $quantity = isset($_POST['quantity']) ? max(1, (int) $_POST['quantity']) : 1;
        $product = fetch_product($product_id);

        if ($product) {
            if (!isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id] = [
                    'id' => $product['id'],
                    'name' => $product['name'],
                    'price' => (float) $product['price'],
                    'quantity' => $quantity,
                    'image_path' => $product['image_path']
                ];
            } else {
                $_SESSION['cart'][$product_id]['quantity'] += $quantity;
            }
        }

        header('Location: /cart.php');
        exit;
    }

    if ($action === 'update') {
        $quantities = $_POST['quantities'] ?? [];
        foreach ($quantities as $product_id => $quantity) {
            $product_id = (int) $product_id;
            $quantity = max(0, (int) $quantity);
            if ($quantity === 0) {
                unset($_SESSION['cart'][$product_id]);
            } elseif (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['quantity'] = $quantity;
            }
        }

        header('Location: /cart.php');
        exit;
    }

}

$cart_items = $_SESSION['cart'];
$cart_total = 0.0;
foreach ($cart_items as $item) {
    $cart_total += $item['price'] * $item['quantity'];
}

require_once __DIR__ . '/partials/header.php';
?>
<section class="py-5">
    <div class="container">
        <h2 class="fw-bold text-primary mb-4">Your Shopping Cart</h2>
        <?php if (count($cart_items) === 0): ?>
            <div class="alert alert-info d-flex justify-content-between align-items-center">
                <div>Your cart is empty. Explore our eco-friendly products to get started.</div>
                <a href="/shop.php" class="btn btn-aips btn-sm">Go to Shop</a>
            </div>
        <?php else: ?>
            <form action="/cart.php" method="post">
                <input type="hidden" name="action" value="update">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                        <tr>
                            <th scope="col">Product</th>
                            <th scope="col">Price</th>
                            <th scope="col" style="width: 140px;">Quantity</th>
                            <th scope="col">Total</th>
                            <th scope="col"></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($cart_items as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="<?php echo htmlspecialchars($item['image_path'] ?: '/assets/img/placeholder-product.svg'); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="rounded me-3" style="width: 70px; height: 70px; object-fit: cover;">
                                        <span class="fw-semibold"><?php echo htmlspecialchars($item['name']); ?></span>
                                    </div>
                                </td>
                                <td>$<?php echo number_format($item['price'], 2); ?></td>
                                <td>
                                    <input type="number" class="form-control" name="quantities[<?php echo (int) $item['id']; ?>]" value="<?php echo (int) $item['quantity']; ?>" min="0">
                                </td>
                                <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                <td>
                                    <button type="submit"
                                            class="btn btn-link text-danger p-0"
                                            name="remove_id"
                                            value="<?php echo (int) $item['id']; ?>"
                                            formaction="/cart.php"
                                            formmethod="post">
                                        Remove
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="h5 mb-0">Cart Total: <span class="text-success">$<?php echo number_format($cart_total, 2); ?></span></div>
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-outline-primary">Update Cart</button>
                        <a href="/checkout.php" class="btn btn-aips">Proceed to Checkout</a>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </div>
</section>
<?php
require_once __DIR__ . '/partials/footer.php';
