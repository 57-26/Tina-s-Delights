<?php
header('Content-Type: application/json');

// Include database connection
require 'db_connect.php';

try {
    // Get the POST data
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    // Validate required data
    if (empty($data['customer']['name']) || empty($data['customer']['phone']) || empty($data['items'])) {
        throw new Exception('Missing required order data');
    }

    // Start transaction
    $pdo->beginTransaction();

    // 1. Save customer information
    $stmt = $pdo->prepare("
        INSERT INTO customers (name, phone, address) 
        VALUES (:name, :phone, :address)
    ");
    $stmt->execute([
        ':name' => $data['customer']['name'],
        ':phone' => $data['customer']['phone'],
        ':address' => $data['customer']['address'] ?? 'Collection'
    ]);
    $customerId = $pdo->lastInsertId();

    // 2. Save order information
    $stmt = $pdo->prepare("
        INSERT INTO orders (
            customer_id, 
            delivery_method, 
            delivery_fee, 
            payment_method, 
            notes, 
            subtotal, 
            total
        ) VALUES (
            :customer_id, 
            :delivery_method, 
            :delivery_fee, 
            :payment_method, 
            :notes, 
            :subtotal, 
            :total
        )
    ");
    $stmt->execute([
        ':customer_id' => $customerId,
        ':delivery_method' => $data['delivery']['method'] ?? 'collection',
        ':delivery_fee' => $data['delivery']['fee'] ?? 0,
        ':payment_method' => $data['payment'] ?? 'cash',
        ':notes' => $data['customer']['notes'] ?? '',
        ':subtotal' => $data['subtotal'],
        ':total' => $data['total']
    ]);
    $orderId = $pdo->lastInsertId();

    // 3. Save order items
    foreach ($data['items'] as $item) {
        $stmt = $pdo->prepare("
            INSERT INTO order_items (
                order_id, 
                item_name, 
                quantity, 
                price
            ) VALUES (
                :order_id, 
                :item_name, 
                :quantity, 
                :price
            )
        ");
        $stmt->execute([
            ':order_id' => $orderId,
            ':item_name' => $item['name'],
            ':quantity' => $item['quantity'],
            ':price' => $item['price']
        ]);
    }

    // Commit transaction
    $pdo->commit();

    // Return success response
    echo json_encode([
        'success' => true,
        'order_id' => $orderId,
        'message' => 'Order successfully saved'
    ]);

} catch (PDOException $e) {
    // Rollback transaction on error
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    // Return error response
    echo json_encode([
        'success' => false,
        'error' => 'Database error: ' . $e->getMessage()
    ]);
    
} catch (Exception $e) {
    // Return error response
    echo json_encode([
        'success' => false,
        'error' => 'Error: ' . $e->getMessage()
    ]);
}
?>