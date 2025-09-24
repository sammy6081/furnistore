<?php
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Cart.php';

class OrderController
{
    private $order;
    private $cart;

    public function __construct()
    {
        $this->order = new Order();
        $this->cart  = new Cart();
    }

    /**
     * Handle checkout submission
     */
    public function placeOrder()
    {
            if (session_status() === PHP_SESSION_NONE) {
            session_start();
            }   


        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user_id'] ?? null;
            $addressChoice = $_POST['address_choice'] ?? 'new';
            $notes = $_POST['notes'] ?? null;

            try {
                if ($addressChoice === 'saved') {
                    // User selected an existing address
                    $addressId = $_POST['address_id'];
                    $orderNumber = $this->order->placeOrder($userId, $this->cart, $addressId, null, $notes);

                } else {
                    // New address submitted
                    $newAddressData = [
                        'full_name'     => $_POST['full_name'],
                        'phone'         => $_POST['phone'],
                        'email'         => $_POST['email'] ?? null,
                        'address_line1' => $_POST['address_line1'],
                        'address_line2' => $_POST['address_line2'] ?? null,
                        'city'          => $_POST['city'],
                        'state'         => $_POST['state'],
                        'postal_code'   => $_POST['postal_code'],
                        'country'       => $_POST['country'],
                    ];

                    $orderNumber = $this->order->placeOrder($userId, $this->cart, null, $newAddressData, $notes);
                }

                // Clear the cart after successful order
                $this->cart->clear();

                // Redirect to thank you page
                header("Location: /thankyou.php?order_number=" . urlencode($orderNumber));
                exit;

            } catch (Exception $e) {
                die("Order placement failed: " . $e->getMessage());
            }
        }
    }
}
?>