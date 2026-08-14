<?php
// Simple PHP backend for DARK STORE
header('Content-Type: application/json');

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'checkout') {
        // Get cart data
        $cart = json_decode($_POST['cart'] ?? '[]', true);
        $email = $_POST['email'] ?? '';
        
        // Validate
        if (empty($cart) || empty($email)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid data']);
            exit;
        }
        
        // Calculate total
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        // Here you would process payment, save order to database, send email, etc.
        // For demo purposes, we'll just log and return success
        
        $order = [
            'order_id' => 'ORD-' . uniqid(),
            'email' => $email,
            'items' => $cart,
            'total' => $total,
            'date' => date('Y-m-d H:i:s'),
            'status' => 'pending'
        ];
        
        // Log order (in production, save to database)
        file_put_contents('orders.log', json_encode($order) . "\n", FILE_APPEND);
        
        echo json_encode([
            'success' => true,
            'message' => 'Order placed successfully',
            'order_id' => $order['order_id']
        ]);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Unknown action']);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>
