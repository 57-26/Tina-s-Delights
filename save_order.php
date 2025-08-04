<?php
header('Content-Type: application/json');

// Database configuration
$host = 'sql309.infinityfree.com';
$dbname = 'if0_39622332_db_onlineorder';
$username = 'if0_39622332';
$password = 'Mancinza01';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    echo json_encode(['success' => false, 'error' => 'Database connection failed']);
    exit;
}

// Get the posted data
$input = file_get_contents("php://input");
$data = json_decode($input, true);

// Verify JSON decoding was successful
if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid JSON data']);
    exit;
}

// Basic validation
if (empty($data) || !isset($data['customer'], $data['items'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid order data']);
    exit;
}

// Additional validation
if (empty($data['customer']['name']) || empty($data['customer']['phone'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Name and phone number are required']);
    exit;
}

try {
    // Begin transaction
    $conn->beginTransaction();

    // Insert customer
    $stmt = $conn->prepare("INSERT INTO customers (name, phone, address) VALUES (:name, :phone, :address)");
    $stmt->execute([
        ':name' => trim($data['customer']['name']),
        ':phone' => trim($data['customer']['phone']),
        ':address' => isset($data['customer']['address']) ? trim($data['customer']['address']) : 'Collection'
    ]);
    $customer_id = $conn->lastInsertId();

    // Insert order
    $stmt = $conn->prepare("
        INSERT INTO orders 
        (customer_id, delivery_method, delivery_fee, payment_method, subtotal, total, notes, status) 
        VALUES 
        (:customer_id, :delivery_method, :delivery_fee, :payment_method, :subtotal, :total, :notes, 'pending')
    ");
    $stmt->execute([
        ':customer_id' => $customer_id,
        ':delivery_method' => $data['delivery']['method'],
        ':delivery_fee' => (float)$data['delivery']['fee'],
        ':payment_method' => $data['payment'],
        ':subtotal' => (float)$data['subtotal'],
        ':total' => (float)$data['total'],
        ':notes' => isset($data['customer']['notes']) ? trim($data['customer']['notes']) : ''
    ]);
    $order_id = $conn->lastInsertId();

    // Insert order items
    $stmt = $conn->prepare("
        INSERT INTO order_items 
        (order_id, product_name, quantity, price) 
        VALUES 
        (:order_id, :product_name, :quantity, :price)
    ");
    
    foreach ($data['items'] as $item) {
        if (empty($item['name']) || !isset($item['price']) || !isset($item['quantity'])) {
            throw new Exception('Invalid item data');
        }
        
        $stmt->execute([
            ':order_id' => $order_id,
            ':product_name' => trim($item['name']),
            ':quantity' => (int)$item['quantity'],
            ':price' => (float)$item['price']
        ]);
    }

    // If payment is card, record payment
    if ($data['payment'] === 'card') {
        $transaction_id = 'DEMO-' . uniqid();
        $stmt = $conn->prepare("
            INSERT INTO payment_transactions 
            (order_id, amount, payment_method, transaction_id, status) 
            VALUES 
            (:order_id, :amount, 'card', :transaction_id, 'pending')
        ");
        $stmt->execute([
            ':order_id' => $order_id,
            ':amount' => (float)$data['total'],
            ':transaction_id' => $transaction_id
        ]);
    }

    // Commit transaction
    $conn->commit();

    // Prepare success response
    $response = [
        'success' => true,
        'order_id' => $order_id,
        'message' => 'Order placed successfully',
        'payment_instructions' => $data['payment'] === 'card' ? [
            'bank' => 'Capitec',
            'account_name' => "Tina's Delights",
            'linked_number' => '+27 73 098 2888',
            'whatsapp_number' => '+27 73 233 1616'
        ] : null
    ];

    echo json_encode($response);

} catch(PDOException $e) {
    if (isset($conn)) {
        $conn->rollBack();
    }
    error_log("Database error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error occurred']);
} catch(Exception $e) {
    if (isset($conn)) {
        $conn->rollBack();
    }
    error_log("Order processing error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>