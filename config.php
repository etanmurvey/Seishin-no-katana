<?php
// === config.php ===
// Edit these values before uploading.
// Put your PDFs in the 'pdfs' folder (create it).
define('BASE_URL', rtrim((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']), '/'));
define('PDF_DIR', __DIR__ . '/pdfs');
define('PRICE_EUR', 10);
define('SECRET_KEY', 'change_this_to_a_long_random_secret'); // used to sign download tokens

// Stripe keys:
// STRIPE_SECRET: Your secret key (starts with sk_live_... or sk_test_...)
// STRIPE_PUBLISHABLE: Your publishable key (starts with pk_live_... or pk_test_...)
define('STRIPE_SECRET', 'sk_test_...'); // replace
define('STRIPE_PUBLISHABLE', 'pk_test_...'); // replace

// Success / Cancel URLs for Stripe Checkout (adjust if placed in subfolder)
define('SUCCESS_URL', BASE_URL . '/success.php?session_id={CHECKOUT_SESSION_ID}');
define('CANCEL_URL', BASE_URL . '/');

?>