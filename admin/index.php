<?php
$page_title = 'Admin Dashboard - All In Packaging Solution';
require_once __DIR__ . '/auth.php';
require_admin();
require_once __DIR__ . '/../includes/functions.php';

$errors = $_SESSION['admin_errors'] ?? [];
$success_message = $_SESSION['admin_success'] ?? '';
unset($_SESSION['admin_errors'], $_SESSION['admin_success']);
$edit_product = null;

function process_product_upload(?array $file): ?string
{
    if (!$file || !isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/svg+xml', 'image/webp'];
    if (!in_array($file['type'], $allowed_types, true)) {
        return null;
    }

    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'product-' . uniqid() . '.' . strtolower($extension);
    $destination_dir = __DIR__ . '/../assets/uploads/';
    if (!is_dir($destination_dir)) {
        mkdir($destination_dir, 0775, true);
    }

    $destination_path = $destination_dir . $filename;
    $web_path = '/assets/uploads/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination_path)) {
        return null;
    }

    return $web_path;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = (float) ($_POST['price'] ?? 0);
        $image_url = trim($_POST['image_url'] ?? '');
        $image_path = $image_url;

        if ($upload_path = process_product_upload($_FILES['image'] ?? null)) {
            $image_path = $upload_path;
        }

        if ($name === '' || $description === '' || $price <= 0) {
            $_SESSION['admin_errors'] = ['Please provide valid product details.'];
        } else {
            if (add_product($name, $description, $price, $image_path)) {
                $_SESSION['admin_success'] = 'Product added successfully.';
            } else {
                $_SESSION['admin_errors'] = ['Failed to add product. Please try again.'];
            }
        }
    }

    if ($action === 'update') {
        $id = (int) ($_POST['product_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = (float) ($_POST['price'] ?? 0);
        $current_image = trim($_POST['current_image'] ?? '');
        $image_url = trim($_POST['image_url'] ?? '');
        $image_path = $image_url !== '' ? $image_url : $current_image;

        if ($upload_path = process_product_upload($_FILES['image'] ?? null)) {
            $image_path = $upload_path;
        }

        if ($id <= 0 || $name === '' || $description === '' || $price <= 0) {
            $_SESSION['admin_errors'] = ['Please provide valid product details for update.'];
        } else {
            if (update_product($id, $name, $description, $price, $image_path)) {
                $_SESSION['admin_success'] = 'Product updated successfully.';
            } else {
                $_SESSION['admin_errors'] = ['Failed to update product. Please try again.'];
            }
        }
    }

    if ($action === 'delete') {
        $id = (int) ($_POST['product_id'] ?? 0);
        if ($id > 0) {
            if (delete_product($id)) {
                $_SESSION['admin_success'] = 'Product deleted.';
            } else {
                $_SESSION['admin_errors'] = ['Unable to delete product.'];
            }
        }
    }

    header('Location: /admin/index.php');
    exit;
}

if (isset($_GET['edit'])) {
    $edit_id = (int) $_GET['edit'];
    $edit_product = fetch_product($edit_id);
}

$products = fetch_products();

require_once __DIR__ . '/../partials/header.php';
?>
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center mb-4">
            <div>
                <h2 class="fw-bold text-primary mb-1">Admin Dashboard</h2>
                <p class="text-secondary mb-0">Manage product inventory and maintain your eco-friendly catalog.</p>
            </div>
            <div class="mt-3 mt-lg-0">
                <a href="/admin/logout.php" class="btn btn-outline-primary">Log Out</a>
            </div>
        </div>
        <?php if ($success_message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
        <?php endif; ?>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <div><?php echo htmlspecialchars($error); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="text-primary mb-3"><?php echo $edit_product ? 'Edit Product' : 'Add Product'; ?></h5>
                        <form method="post" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="<?php echo $edit_product ? 'update' : 'add'; ?>">
                            <?php if ($edit_product): ?>
                                <input type="hidden" name="product_id" value="<?php echo (int) $edit_product['id']; ?>">
                                <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($edit_product['image_path']); ?>">
                            <?php endif; ?>
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="name" name="name" required value="<?php echo $edit_product ? htmlspecialchars($edit_product['name']) : ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3" required><?php echo $edit_product ? htmlspecialchars($edit_product['description']) : ''; ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="price" class="form-label">Price (USD)</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="price" name="price" required value="<?php echo $edit_product ? htmlspecialchars($edit_product['price']) : ''; ?>">
                            </div>
                            <div class="mb-3">
                                <label for="image" class="form-label">Upload Image</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                <div class="form-text">Optional. JPG, PNG, GIF, SVG, or WEBP.</div>
                            </div>
                            <div class="mb-3">
                                <label for="image_url" class="form-label">Image URL</label>
                                <input type="url" class="form-control" id="image_url" name="image_url" placeholder="https://example.com/product.jpg" value="<?php echo $edit_product ? htmlspecialchars($edit_product['image_path']) : ''; ?>">
                                <div class="form-text">Provide a direct image URL if not uploading.</div>
                            </div>
                            <button type="submit" class="btn btn-aips w-100"><?php echo $edit_product ? 'Update Product' : 'Add Product'; ?></button>
                        </form>
                        <?php if ($edit_product): ?>
                            <a href="/admin/index.php" class="btn btn-link w-100 mt-2">Cancel Editing</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="text-primary mb-3">Products</h5>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                <tr>
                                    <th scope="col">Image</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Updated</th>
                                    <th scope="col" class="text-end">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php if (count($products) === 0): ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-secondary py-4">No products found. Add your first eco-friendly item.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($products as $product): ?>
                                        <tr>
                                            <td>
                                                <img src="<?php echo htmlspecialchars($product['image_path'] ?: '/assets/img/placeholder-product.svg'); ?>"
                                                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                                                     class="rounded"
                                                     style="width: 60px; height: 60px; object-fit: cover;">
                                            </td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($product['name']); ?></strong><br>
                                                <small class="text-secondary"><?php echo htmlspecialchars($product['description']); ?></small>
                                            </td>
                                            <td>$<?php echo number_format((float) $product['price'], 2); ?></td>
                                            <td><?php echo htmlspecialchars(date('M j, Y', strtotime($product['updated_at'] ?? $product['created_at']))); ?></td>
                                            <td class="text-end">
                                                <a href="/admin/index.php?edit=<?php echo (int) $product['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                                <form action="/admin/index.php" method="post" class="d-inline">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="product_id" value="<?php echo (int) $product['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this product?');">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
require_once __DIR__ . '/../partials/footer.php';
