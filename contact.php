<?php
$page_title = 'Contact Us - All In Packaging Solution';
require_once __DIR__ . '/includes/functions.php';

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $message === '') {
        $error_message = 'Please fill in all fields before submitting the form.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please provide a valid email address.';
    } else {
        if (save_contact_message($name, $email, $message)) {
            $success_message = 'Thank you for reaching out! Our team will get back to you soon.';
        } else {
            $error_message = 'Unable to send your message at this time. Please try again later.';
        }
    }
}

require_once __DIR__ . '/partials/header.php';
?>
<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <h2 class="fw-bold text-primary mb-3">Contact All In Packaging Solution</h2>
                <p class="text-secondary mb-4">
                    We’re here to help you build safe, clean, and sustainable packaging experiences.
                    Submit the form and our specialists will connect with you promptly.
                </p>
                <?php if ($success_message): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
                <?php elseif ($error_message): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>
                <form method="post" class="card border-0 shadow-sm p-4">
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" required value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="5" required><?php echo isset($message) ? htmlspecialchars($message) : ''; ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-aips">Send Message</button>
                </form>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="text-primary mb-3">Company Details</h5>
                        <p class="text-secondary">
                            <strong>Address:</strong><br>
                            Plot 12 Eco Industrial Park,<br>
                            Greenway District, Lagos, Nigeria.
                        </p>
                        <p class="text-secondary">
                            <strong>Email:</strong><br>
                            <a href="mailto:hello@aips.com" class="text-decoration-none">hello@aips.com</a>
                        </p>
                        <p class="text-secondary">
                            <strong>Phone:</strong><br>
                            <a href="tel:+234700AIPS" class="text-decoration-none">+234 700 AIPS</a>
                        </p>
                        <h5 class="text-primary mt-4 mb-3">Business Hours</h5>
                        <ul class="list-unstyled text-secondary">
                            <li>Monday - Friday: 8:00 AM - 6:00 PM</li>
                            <li>Saturday: 9:00 AM - 2:00 PM</li>
                            <li>Sunday: Closed</li>
                        </ul>
                        <div class="ratio ratio-4x3">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31691.198011903705!2d3.3479967999999998!3d6.5243793!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x103bf51c5edec3fb%3A0xef5a9d1fba07e9f1!2sLagos%2C%20Nigeria!5e0!3m2!1sen!2sng!4v1705496480000!5m2!1sen!2sng"
                                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
require_once __DIR__ . '/partials/footer.php';
