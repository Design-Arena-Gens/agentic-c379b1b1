<?php
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /checkout.php');
    exit;
}

$cart_items = $_SESSION['cart'] ?? [];
if (count($cart_items) === 0) {
    header('Location: /cart.php');
    exit;
}

$customer_name = trim($_POST['customer_name'] ?? '');
$customer_email = trim($_POST['customer_email'] ?? '');
$customer_phone = trim($_POST['customer_phone'] ?? '');
$total_amount = (float) ($_POST['total_amount'] ?? 0);

if ($customer_name === '' || $customer_email === '' || $customer_phone === '' || $total_amount <= 0) {
    $_SESSION['checkout_error'] = 'Please provide valid details to proceed with payment.';
    header('Location: /checkout.php');
    exit;
}

$tx_ref = 'AIPS-' . time() . '-' . bin2hex(random_bytes(3));

$items = [];
foreach ($cart_items as $item) {
    $items[] = [
        'name' => $item['name'],
        'quantity' => $item['quantity'],
        'price' => $item['price'],
    ];
}

$payload = [
    'tx_ref' => $tx_ref,
    'amount' => number_format($total_amount, 2, '.', ''),
    'currency' => 'USD',
    'redirect_url' => FLW_REDIRECT_URL,
    'payment_options' => 'card,account,banktransfer',
    'meta' => [
        'cart' => $items,
    ],
    'customer' => [
        'email' => $customer_email,
        'phonenumber' => $customer_phone,
        'name' => $customer_name,
    ],
    'customizations' => [
        'title' => 'All In Packaging Solution',
        'description' => 'Eco-friendly packaging purchase',
        'logo' => 'https://agentic-c379b1b1.vercel.app/assets/img/logo.svg',
    ],
];

$ch = curl_init('https://api.flutterwave.com/v3/payments');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . FLW_SECRET_KEY,
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_error = curl_error($ch);
curl_close($ch);

if ($response === false || $http_code >= 400) {
    $_SESSION['checkout_error'] = 'Unable to initiate payment. Please try again.';
    if ($curl_error) {
        $_SESSION['checkout_error'] .= ' Error: ' . $curl_error;
    }
    header('Location: /checkout.php');
    exit;
}

$data = json_decode($response, true);

if (!isset($data['status']) || $data['status'] !== 'success') {
    $_SESSION['checkout_error'] = 'Flutterwave returned an unexpected response.';
    header('Location: /checkout.php');
    exit;
}

if (!isset($data['data']['link'])) {
    $_SESSION['checkout_error'] = 'Missing payment link from Flutterwave.';
    header('Location: /checkout.php');
    exit;
}

$_SESSION['pending_tx_ref'] = $tx_ref;
$_SESSION['pending_total'] = $total_amount;
$_SESSION['pending_customer'] = [
    'name' => $customer_name,
    'email' => $customer_email,
    'phone' => $customer_phone,
];

header('Location: ' . $data['data']['link']);
exit;
