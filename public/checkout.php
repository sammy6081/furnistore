<?php

declare(strict_types=1);

/**
 * public/checkout.php - placeholder to demonstrate Stripe integration
 * Replace STRIPE_SECRET with env var in production.
 */

require_once __DIR__ . '/../vendor/autoload.php'; // if you use the Stripe PHP lib

// Note: For housing in this example we do not include the Stripe library.
// For production: composer require stripe/stripe-php and then use \Stripe\StripeClient

// This file acts as server endpoint that would create a PaymentIntent and return the client secret.
// Keep your secret key out of your repo and inside environment variables.
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit();
}

// Example skeleton response:
echo json_encode(['clientSecret' => 'sk_test_client_secret_placeholder']);
exit();
