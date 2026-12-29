<?php
session_start();
include('config/constants.php');

// Verify payment details exist in session
if (!isset($_SESSION['payment_details']) || empty($_SESSION['payment_details'])) {
    header("Location: orders.php");
    exit();
}

$order_id = $_GET['order_id'] ?? 0;
$payment_details = $_SESSION['payment_details'];

// Verify order ID matches session
if ($order_id != $payment_details['order_id']) {
    header("Location: orders.php");
    exit();
}

// Get order details
$stmt = $conn->prepare("SELECT id, total, status FROM tbl_order WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();
$stmt->close();

// Verify order exists and matches payment amount
if (!$order || $order['total'] != $payment_details['amount'] || $order['status'] === 'Paid') {
    header("Location: orders.php");
    exit();
}

// Process payment (in a real app, this would communicate with a payment gateway)
try {
    // Begin transaction
    mysqli_begin_transaction($conn);
    
    // Insert payment record
    $stmt = $conn->prepare("INSERT INTO tbl_payment (order_id, payment_method, amount, last_four, transaction_date) 
                           VALUES (?, 'Credit Card', ?, ?, NOW())");
    $stmt->bind_param("ids", $order_id, $payment_details['amount'], $payment_details['last_four']);
    $stmt->execute();
    $payment_id = $stmt->insert_id;
    $stmt->close();
    
    // Update order status
    $stmt = $conn->prepare("UPDATE tbl_order SET status='Paid', payment_id=? WHERE id=?");
    $stmt->bind_param("ii", $payment_id, $order_id);
    $stmt->execute();
    $stmt->close();
    
    // Commit transaction
    mysqli_commit($conn);
    
    // Clear payment session
    unset($_SESSION['payment_details']);
    
} catch (Exception $e) {
    // Rollback on error
    mysqli_rollback($conn);
    header("Location: payment.php?order_id=" . $order_id . "&error=Payment processing failed");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful - Restaurant Name</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --success-color: #28a745;
            --text-color: #333;
            --light-gray: #f8f9fa;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light-gray);
            color: var(--text-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        
        .success-container {
            max-width: 600px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            text-align: center;
            padding: 2rem;
        }
        
        .success-icon {
            color: var(--success-color);
            font-size: 5rem;
            margin-bottom: 1.5rem;
            animation: bounce 1s;
        }
        
        .success-message h2 {
            color: var(--success-color);
            margin-bottom: 1rem;
        }
        
        .order-details {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 1.5rem;
            margin: 1.5rem 0;
            text-align: left;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }
        
        .detail-label {
            font-weight: 600;
        }
        
        .btn-home {
            background-color: var(--success-color);
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s;
            margin-top: 1rem;
        }
        
        .btn-home:hover {
            background-color: #218838;
            color: white;
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
            40% {transform: translateY(-20px);}
            60% {transform: translateY(-10px);}
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .confetti {
            position: fixed;
            width: 10px;
            height: 10px;
            background-color: var(--success-color);
            opacity: 0;
            animation: confetti 3s ease-in-out;
            z-index: 1000;
        }
        
        @keyframes confetti {
            0% { transform: translateY(0) rotate(0deg); opacity: 1; }
            100% { transform: translateY(100vh) rotate(720deg); opacity: 0; }
        }
    </style>
</head>
<body>
    <div class="success-container animate__animated animate__fadeIn">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        
        <div class="success-message">
            <h2>Payment Successful!</h2>
            <p>Thank you for your order. We've received your payment.</p>
        </div>
        
        <div class="order-details">
            <div class="detail-row">
                <span class="detail-label">Order Number:</span>
                <span>#<?= htmlspecialchars($order_id) ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Payment Method:</span>
                <span>Credit Card (•••• <?= htmlspecialchars($payment_details['last_four']) ?>)</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Amount Paid:</span>
                <span>$<?= number_format($payment_details['amount'], 2) ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Date:</span>
                <span><?= date('F j, Y \a\t g:i a') ?></span>
            </div>
        </div>
        
        <p>We've sent a confirmation email with your order details.</p>
        
        <a href="index.php" class="btn-home">
            <i class="fas fa-home"></i> Back to Home
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Create confetti effect
        function createConfetti() {
            const colors = ['#28a745', '#218838', '#20c997', '#fd7e14', '#ffc107'];
            
            for (let i = 0; i < 50; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                confetti.style.left = Math.random() * 100 + 'vw';
                confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.width = Math.random() * 10 + 5 + 'px';
                confetti.style.height = Math.random() * 10 + 5 + 'px';
                confetti.style.animationDuration = Math.random() * 2 + 2 + 's';
                document.body.appendChild(confetti);
                
                // Remove confetti after animation
                setTimeout(() => {
                    confetti.remove();
                }, 3000);
            }
        }
        
        // Run confetti when page loads
        window.onload = createConfetti;
    </script>
</body>
</html>