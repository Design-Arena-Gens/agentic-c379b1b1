<?php
$page_title = 'Checkout Status - All In Packaging Solution';
require_once __DIR__ . '/includes/functions.php';

$status = $_GET['status'] ?? '';
$tx_ref = $_GET['tx_ref'] ?? '';
$transaction_id = $_GET['transaction_id'] ?? '';
$message = '';
$success = false;

if ($status === 'successful' && $transaction_id !== '') {
    $verify_url = 'https://api.flutterwave.com/v3/transactions/' . urlencode($transaction_id) . '/verify';
    $ch = curl_init($verify_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . FLW_SECRET_KEY,
    ]);
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    curl_close($ch);

    if ($response !== false && $http_code < 400) {
        $data = json_decode($response, true);
        if (isset($data['status']) && $data['status'] === 'success' && isset($data['data']['status']) && $data['data']['status'] === 'successful') {
            $success = true;
            $message = 'Payment successful! Your eco-friendly products will be prepared shortly.';
            unset($_SESSION['cart'], $_SESSION['pending_tx_ref'], $_SESSION['pending_total'], $_SESSION['pending_customer']);
        } else {
            $message = 'Payment verification failed. Please contact support with reference ' . htmlspecialchars($tx_ref);
        }
    } else {
        $message = 'Could not verify payment at this time.';
        if ($curl_error) {
            $message .= ' Error: ' . htmlspecialchars($curl_error);
        }
    }
} elseif ($status === 'cancelled') {
    $message = 'Payment was cancelled. You can try again when ready.';
} else {
    $message = 'No payment information available. Please complete your checkout.';
}

require_once __DIR__ . '/partials/header.php';
?>
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <?php if ($success): ?>
                            <div class="mb-4">
                                <span class="display-1 text-success">&check;</span>
                            </div>
                            <h2 class="fw-bold text-primary mb-3">Thank You!</h2>
                            <p class="lead text-secondary"><?php echo htmlspecialchars($message); ?></p>
                            <p class="text-muted mb-4">Transaction Reference: <?php echo htmlspecialchars($tx_ref); ?></p>
                            <a href="/shop.php" class="btn btn-aips">Continue Shopping</a>
                        <?php else: ?>
                            <div class="mb-4">
                                <span class="display-1 text-warning">&#9888;</span>
                            </div>
                            <h2 class="fw-bold text-primary mb-3">Payment Update</h2>
                            <p class="lead text-secondary"><?php echo htmlspecialchars($message); ?></p>
                            <div class="d-flex justify-content-center gap-3">
                                <a href="/checkout.php" class="btn btn-aips">Try Again</a>
                                <a href="/contact.php" class="btn btn-outline-primary">Contact Support</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
require_once __DIR__ . '/partials/footer.php';
