<?php
$page_title = 'Checkout - All In Packaging Solution';
require_once __DIR__ . '/includes/functions.php';

$cart_items = $_SESSION['cart'] ?? [];
if (count($cart_items) === 0) {
    header('Location: /cart.php');
    exit;
}

$cart_total = 0.0;
foreach ($cart_items as $item) {
    $cart_total += $item['price'] * $item['quantity'];
}

$checkout_error = $_SESSION['checkout_error'] ?? '';
unset($_SESSION['checkout_error']);

require_once __DIR__ . '/partials/header.php';
?>
<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-7">
                <h2 class="fw-bold text-primary mb-3">Secure Checkout</h2>
                <p class="text-secondary">Provide your details to complete payment via Flutterwave.</p>
                <?php if ($checkout_error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($checkout_error); ?></div>
                <?php endif; ?>
                <form action="/flutterwave_checkout.php" method="post" class="card border-0 shadow-sm p-4">
                    <div class="mb-3">
                        <label for="customer_name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="customer_email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="customer_email" name="customer_email" required>
                    </div>
                    <div class="mb-3">
                        <label for="customer_phone" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" id="customer_phone" name="customer_phone" required>
                    </div>
                    <input type="hidden" name="total_amount" value="<?php echo number_format($cart_total, 2, '.', ''); ?>">
                    <button type="submit" class="btn btn-aips btn-lg">Pay $<?php echo number_format($cart_total, 2); ?> with Flutterwave</button>
                </form>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0 text-primary">Order Summary</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($cart_items as $item): ?>
                            <li class="list-group-item d-flex justify-content-between">
                                <div>
                                    <strong><?php echo htmlspecialchars($item['name']); ?></strong><br>
                                    <small class="text-secondary">Qty: <?php echo (int) $item['quantity']; ?></small>
                                </div>
                                <span>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="card-footer bg-white border-0 d-flex justify-content-between">
                        <strong>Total</strong>
                        <strong class="text-success">$<?php echo number_format($cart_total, 2); ?></strong>
                    </div>
                </div>
                <div class="alert alert-info mt-4">
                    <strong>Secure Payments:</strong> We partner with Flutterwave to process your transaction safely.
                </div>
            </div>
        </div>
    </div>
</section>
<?php
require_once __DIR__ . '/partials/footer.php';
