<?php
session_start();
include('config/constants.php');

$order_id = $_GET['order_id'] ?? 0;
$error = '';

// Validate order exists and is unpaid
if ($order_id) {
    $stmt = $conn->prepare("SELECT id, total, status FROM tbl_order WHERE id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $order = $result->fetch_assoc();
    $stmt->close();

    if (!$order || $order['status'] === 'Paid') {
        header("Location: orders.php");
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $card_number = preg_replace('/\s+/', '', $_POST['card_number'] ?? '');
    $expiry = $_POST['expiry'] ?? '';
    $cvv = $_POST['cvv'] ?? '';
    $name_on_card = trim($_POST['name_on_card'] ?? '');

    // Enhanced validation
    $valid = true;
    
    // Card number validation (Luhn algorithm)
    if (!preg_match('/^\d{16}$/', $card_number) || !luhnCheck($card_number)) {
    $valid = false;
    $error = "Invalid card number";
}
    
    // Expiry date validation
    if (preg_match('/^(\d{2})\/(\d{2})$/', $expiry, $matches)) {
        $month = $matches[1];
        $year = '20' . $matches[2];
        $currentYear = date('Y');
        $currentMonth = date('m');
        
        if ($month < 1 || $month > 12 || 
            $year < $currentYear || 
            ($year == $currentYear && $month < $currentMonth)) {
            $valid = false;
            $error = "Card has expired";
        }
    } else {
        $valid = false;
        $error = "Invalid expiry format (MM/YY)";
    }
    
    // CVV validation
    if (!preg_match('/^\d{3,4}$/', $cvv)) {
        $valid = false;
        $error = "Invalid CVV";
    }
    
    // Name validation
if (empty($name_on_card)) {        
    $valid = false;
        $error = "Cardholder name is required";
    }

    if ($valid) {
        // Store payment in session (in a real app, you'd process with a payment gateway)
        $_SESSION['payment_details'] = [
            'order_id' => $order_id,
            'amount' => $order['total'],
            'last_four' => substr($card_number, -4),
            'timestamp' => time()
        ];
        
        header("Location: payment_process.php?order_id=" . urlencode($order_id));
        exit();
    }
}

// Luhn algorithm for card number validation
function luhnCheck($number) {
    $sum = 0;
    $numDigits = strlen($number);
    $parity = $numDigits % 2;
    
    for ($i = 0; $i < $numDigits; $i++) {
        $digit = $number[$i];
        if ($i % 2 == $parity) {
            $digit *= 2;
            if ($digit > 9) {
                $digit -= 9;
            }
        }
        $sum += $digit;
    }
    
    return ($sum % 10) == 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Payment - Restaurant Name</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #28a745;
            --secondary-color: #218838;
            --error-color: #dc3545;
            --text-color: #333;
            --light-gray: #f8f9fa;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light-gray);
            color: var(--text-color);
        }
        
        .payment-container {
            max-width: 500px;
            margin: 2rem auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .payment-header {
            background-color: var(--primary-color);
            color: white;
            padding: 1.5rem;
            text-align: center;
        }
        
        .payment-body {
            padding: 2rem;
        }
        
        .form-label {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .form-control {
            padding: 0.75rem;
            border-radius: 5px;
            border: 1px solid #ced4da;
            transition: border-color 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(40, 167, 69, 0.25);
        }
        
        .card-icons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin: 1rem 0;
        }
        
        .card-icon {
            width: 50px;
            opacity: 0.7;
            transition: opacity 0.3s;
        }
        
        .card-icon:hover {
            opacity: 1;
        }
        
        .btn-pay {
            background-color: var(--primary-color);
            border: none;
            padding: 0.75rem;
            font-weight: 600;
            width: 100%;
            transition: background-color 0.3s;
        }
        
        .btn-pay:hover {
            background-color: var(--secondary-color);
        }
        
        .error-message {
            color: var(--error-color);
            font-weight: 600;
            text-align: center;
            margin-bottom: 1rem;
        }
        
        .order-summary {
            background-color: #f8f9fa;
            border-radius: 5px;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .input-group {
            position: relative;
        }
        
        .card-type-icon {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            width: 30px;
            display: none;
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <div class="payment-header">
            <h2><i class="fas fa-lock"></i> Secure Payment</h2>
            <p>Complete your order #<?= htmlspecialchars($order_id) ?></p>
        </div>
        
        <div class="payment-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger error-message">
                    <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            
            <div class="order-summary">
                <h5>Order Summary</h5>
                <p><strong>Order ID:</strong> #<?= htmlspecialchars($order_id) ?></p>
                <p><strong>Amount to Pay:</strong> $<?= number_format($order['total'] ?? 0, 2) ?></p>
            </div>
            
            <div class="card-icons">
                <img src="https://img.icons8.com/color/48/visa.png" alt="Visa" class="card-icon">
                <img src="https://img.icons8.com/color/48/mastercard-logo.png" alt="MasterCard" class="card-icon">
                <img src="https://img.icons8.com/color/48/amex.png" alt="Amex" class="card-icon">
                <img src="https://img.icons8.com/color/48/discover.png" alt="Discover" class="card-icon">
            </div>
            
            <form method="POST" id="payment-form">
                <div class="mb-3">
                    <label for="card_number" class="form-label">Card Number</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="card_number" name="card_number" 
                               placeholder="1234 5678 9012 3456" required maxlength="19"
                               oninput="formatCardNumber(this); detectCardType(this.value)">
                        <img id="card-type-icon" class="card-type-icon" src="" alt="">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="expiry" class="form-label">Expiry Date</label>
                        <input type="text" class="form-control" id="expiry" name="expiry" 
                               placeholder="MM/YY" required maxlength="5"
                               oninput="formatExpiry(this)">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="cvv" class="form-label">CVV</label>
                        <input type="number" class="form-control" id="cvv" name="cvv" 
                               placeholder="123" required min="100" max="9999"
                               oninput="this.value = this.value.slice(0, 4)">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="name_on_card" class="form-label">Name on Card</label>
                    <input type="text" class="form-control" id="name_on_card" name="name_on_card" 
                           placeholder="John Doe" required>
                </div>
                
                <button type="submit" class="btn btn-pay">
                    <i class="fas fa-lock"></i> Pay $<?= number_format($order['total'] ?? 0, 2) ?>
                </button>
                
                <div class="mt-3 text-center text-muted">
                    <small><i class="fas fa-shield-alt"></i> Your payment is secured with 256-bit SSL encryption</small>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Format card number with spaces
        function formatCardNumber(input) {
            let value = input.value.replace(/\s+/g, '');
            if (value.length > 16) value = value.substring(0, 16);
            
            let formatted = '';
            for (let i = 0; i < value.length; i++) {
                if (i > 0 && i % 4 === 0) formatted += ' ';
                formatted += value[i];
            }
            
            input.value = formatted;
        }
        
        // Format expiry date
        function formatExpiry(input) {
            let value = input.value.replace(/\D/g, '');
            if (value.length > 4) value = value.substring(0, 4);
            
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2);
            }
            
            input.value = value;
        }
        
        // Detect card type and show icon
        function detectCardType(cardNumber) {
            const cardNumberClean = cardNumber.replace(/\s+/g, '');
            const icon = document.getElementById('card-type-icon');
            
            if (/^4/.test(cardNumberClean)) {
                icon.src = 'https://img.icons8.com/color/48/visa.png';
                icon.style.display = 'block';
            } else if (/^5[1-5]/.test(cardNumberClean)) {
                icon.src = 'https://img.icons8.com/color/48/mastercard-logo.png';
                icon.style.display = 'block';
            } else if (/^3[47]/.test(cardNumberClean)) {
                icon.src = 'https://img.icons8.com/color/48/amex.png';
                icon.style.display = 'block';
            } else if (/^6(?:011|5)/.test(cardNumberClean)) {
                icon.src = 'https://img.icons8.com/color/48/discover.png';
                icon.style.display = 'block';
            } else {
                icon.style.display = 'none';
            }
        }
    </script>
</body>
</html>