<?php
$page_title = 'Shop - All In Packaging Solution';
require_once __DIR__ . '/includes/functions.php';
$products = fetch_products();
require_once __DIR__ . '/partials/header.php';
?>
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4">
            <div>
                <h2 class="fw-bold text-primary mb-1">Shop Eco-Friendly Packaging</h2>
                <p class="text-secondary mb-0">Select sustainable cups, boxes, and containers crafted for safety and cleanliness.</p>
            </div>
            <a href="/cart.php" class="btn btn-outline-primary mt-3 mt-md-0">Go to Cart</a>
        </div>
        <div class="row g-4">
            <?php if (count($products) === 0): ?>
                <div class="col-12">
                    <div class="alert alert-info mb-0">No products available yet. Please check back soon.</div>
                </div>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                    <div class="col-md-4">
                        <div class="card product-card h-100">
                            <img src="<?php echo htmlspecialchars($product['image_path'] ?: '/assets/img/placeholder-product.svg'); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title text-primary"><?php echo htmlspecialchars($product['name']); ?></h5>
                                <p class="card-text text-secondary flex-grow-1"><?php echo htmlspecialchars($product['description']); ?></p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <span class="h6 mb-0 text-success">$<?php echo number_format((float) $product['price'], 2); ?></span>
                                    <form action="/cart.php" method="post" class="d-flex align-items-center gap-2">
                                        <input type="hidden" name="action" value="add">
                                        <input type="hidden" name="product_id" value="<?php echo (int) $product['id']; ?>">
                                        <input type="number" name="quantity" value="1" min="1" class="form-control form-control-sm" style="width: 80px;">
                                        <button type="submit" class="btn btn-aips btn-sm">Add to Cart</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php
require_once __DIR__ . '/partials/footer.php';
