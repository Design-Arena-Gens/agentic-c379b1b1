<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page_title = $page_title ?? 'All In Packaging Solution';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDrmGmvdSleYhi6RkJwWXQ5Nq9Pl0x4" crossorigin="anonymous">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="bg-white shadow-sm">
    <div class="container py-3 d-flex flex-column flex-md-row align-items-center justify-content-between">
        <a href="/index.php" class="d-flex align-items-center text-decoration-none">
            <img src="/assets/img/logo.svg" alt="AIPS Logo" class="me-2" height="48">
            <div>
                <h1 class="h5 mb-0 text-primary">All In Packaging Solution</h1>
                <small class="text-secondary">Safety &amp; Clean</small>
            </div>
        </a>
        <nav class="mt-3 mt-md-0">
            <ul class="nav">
                <li class="nav-item"><a class="nav-link" href="/index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/shop.php">Shop</a></li>
                <li class="nav-item"><a class="nav-link" href="/cart.php">Cart<?php
                    $cart_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
                    if ($cart_count > 0) {
                        echo ' (' . $cart_count . ')';
                    }
                ?></a></li>
                <li class="nav-item"><a class="nav-link" href="/contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="/admin/index.php">Admin</a></li>
            </ul>
        </nav>
    </div>
</header>
<main class="flex-grow-1">
