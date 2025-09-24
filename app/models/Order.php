<?php
require_once __DIR__ . '/../config/Database.php';

class Order
{
    private $conn;
    private $table_orders = "orders";
    private $table_items  = "order_items";
    private $table_addresses = "addresses";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Generate unique order number like FN-2025-000123
     */
    private function generateOrderNumber()
    {
        $year = date("Y");
        $rand = str_pad(mt_rand(1, 999999), 6, "0", STR_PAD_LEFT);
        return "FN-{$year}-{$rand}";
    }

    /**
     * Save new address if needed
     */
    public function createAddress($data, $userId = null)
    {
        $sql = "INSERT INTO {$this->table_addresses} 
                (user_id, full_name, phone, email, address_line1, address_line2, city, state, postal_code, country, is_default)
                VALUES (:user_id, :full_name, :phone, :email, :address_line1, :address_line2, :city, :state, :postal_code, :country, 0)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':user_id'       => $userId,
            ':full_name'     => $data['full_name'],
            ':phone'         => $data['phone'],
            ':email'         => $data['email'] ?? null,
            ':address_line1' => $data['address_line1'],
            ':address_line2' => $data['address_line2'] ?? null,
            ':city'          => $data['city'],
            ':state'         => $data['state'],
            ':postal_code'   => $data['postal_code'],
            ':country'       => $data['country'],
        ]);
        return $this->conn->lastInsertId();
    }

    /**
     * Place order
     */
    public function placeOrder($userId, $cart, $addressId = null, $newAddressData = null, $notes = null)
    {
        try {
            $this->conn->beginTransaction();

            // Use saved address or create new one
            if ($addressId) {
                $shippingAddressId = $addressId;
            } else {
                $shippingAddressId = $this->createAddress($newAddressData, $userId);
            }

            // Totals
            $subtotal = $cart->getTotal();
            $shipping = 0; // we can extend later
            $discount = 0;
            $grandTotal = $subtotal + $shipping - $discount;

            // Insert order
            $orderNumber = $this->generateOrderNumber();
            $sql = "INSERT INTO {$this->table_orders}
                    (user_id, order_number, status, subtotal, shipping_fee, discount_total, grand_total, shipping_address_id, billing_address_id, notes, placed_at)
                    VALUES (:user_id, :order_number, 'pending', :subtotal, :shipping_fee, :discount_total, :grand_total, :shipping_address_id, :billing_address_id, :notes, NOW())";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':user_id'            => $userId,
                ':order_number'       => $orderNumber,
                ':subtotal'           => $subtotal,
                ':shipping_fee'       => $shipping,
                ':discount_total'     => $discount,
                ':grand_total'        => $grandTotal,
                ':shipping_address_id'=> $shippingAddressId,
                ':billing_address_id' => $shippingAddressId, // for now, same as shipping
                ':notes'              => $notes,
            ]);

            $orderId = $this->conn->lastInsertId();

            // Insert order items
            foreach ($cart->getItems() as $item) {
                $lineTotal = $item['price'] * $item['qty'];
                $sql = "INSERT INTO {$this->table_items}
                        (order_id, product_id, product_name, sku, unit_price, quantity, line_total)
                        VALUES (:order_id, :product_id, :product_name, :sku, :unit_price, :quantity, :line_total)";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([
                    ':order_id'     => $orderId,
                    ':product_id'   => $item['id'],
                    ':product_name' => $item['name'],
                    ':sku'          => $item['sku'] ?? '',
                    ':unit_price'   => $item['price'],
                    ':quantity'     => $item['qty'],
                    ':line_total'   => $lineTotal,
                ]);
            }

            $this->conn->commit();

            return $orderNumber;

        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }
}
?>