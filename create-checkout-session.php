<?php
require 'vendor/autoload.php';
\Stripe\Stripe::setApiKey('sk_test_...');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = isset($_POST['amount']) ? (int) $_POST['amount'] * 100 : 0;
    $booking_id = $_POST['booking_id'] ?? 'Unknown';

    try {
        $session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'inr',
                    'product_data' => [
                        'name' => "Travel Package - Booking ID: $booking_id",
                    ],
                    'unit_amount' => $amount,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => 'http://localhost/success.php',
            'cancel_url' => 'http://localhost/cancel.php',
        ]);

        header("Location: " . $session->url);
        exit;
    } catch (Exception $e) {
        echo 'Error: ' . $e->getMessage();
    }
}
?>
