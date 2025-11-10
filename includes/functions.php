<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/sample_data.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!DB_CONNECTED && !isset($_SESSION['fallback_products'])) {
    $_SESSION['fallback_products'] = $sample_products;
}

function fetch_products(): array
{
    global $connection;
    if (!DB_CONNECTED) {
        return array_values($_SESSION['fallback_products'] ?? []);
    }
    $sql = 'SELECT * FROM products ORDER BY created_at DESC';
    $result = mysqli_query($connection, $sql);

    if (!$result) {
        return [];
    }

    $products = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }

    return $products;
}

function fetch_product(int $id): ?array
{
    global $connection;
    if (!DB_CONNECTED) {
        $products = $_SESSION['fallback_products'] ?? [];
        foreach ($products as $product) {
            if ((int) $product['id'] === $id) {
                return $product;
            }
        }
        return null;
    }
    $stmt = mysqli_prepare($connection, 'SELECT * FROM products WHERE id = ?');
    if (!$stmt) {
        return null;
    }

    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    return $product ?: null;
}

function add_product(string $name, string $description, float $price, string $image_path): bool
{
    global $connection;
    if (!DB_CONNECTED) {
        $products = $_SESSION['fallback_products'] ?? [];
        $next_id = 1;
        if (!empty($products)) {
            $ids = array_column($products, 'id');
            $next_id = max($ids) + 1;
        }
        $products[] = [
            'id' => $next_id,
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'image_path' => $image_path,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        $_SESSION['fallback_products'] = $products;
        return true;
    }
    $stmt = mysqli_prepare($connection, 'INSERT INTO products (name, description, price, image_path) VALUES (?, ?, ?, ?)');
    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, 'ssds', $name, $description, $price, $image_path);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $result;
}

function update_product(int $id, string $name, string $description, float $price, string $image_path): bool
{
    global $connection;
    if (!DB_CONNECTED) {
        $products = $_SESSION['fallback_products'] ?? [];
        foreach ($products as &$product) {
            if ((int) $product['id'] === $id) {
                $product['name'] = $name;
                $product['description'] = $description;
                $product['price'] = $price;
                $product['image_path'] = $image_path;
                $product['updated_at'] = date('Y-m-d H:i:s');
                $_SESSION['fallback_products'] = $products;
                return true;
            }
        }
        return false;
    }
    $stmt = mysqli_prepare($connection, 'UPDATE products SET name = ?, description = ?, price = ?, image_path = ?, updated_at = NOW() WHERE id = ?');
    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, 'ssdsi', $name, $description, $price, $image_path, $id);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $result;
}

function delete_product(int $id): bool
{
    global $connection;
    if (!DB_CONNECTED) {
        $products = $_SESSION['fallback_products'] ?? [];
        $products = array_filter($products, static function ($product) use ($id) {
            return (int) $product['id'] !== $id;
        });
        $_SESSION['fallback_products'] = array_values($products);
        return true;
    }
    $stmt = mysqli_prepare($connection, 'DELETE FROM products WHERE id = ?');
    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, 'i', $id);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $result;
}

function save_contact_message(string $name, string $email, string $message): bool
{
    global $connection;
    if (!DB_CONNECTED) {
        $_SESSION['fallback_messages'][] = [
            'name' => $name,
            'email' => $email,
            'message' => $message,
            'created_at' => date('Y-m-d H:i:s'),
        ];
        return true;
    }
    $stmt = mysqli_prepare($connection, 'INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)');
    if (!$stmt) {
        return false;
    }

    mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $message);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    return $result;
}
