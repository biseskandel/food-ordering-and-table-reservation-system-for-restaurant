<?php
$showAlert = false; 
$showError = false; 
$exists = false;
    
if($_SERVER["REQUEST_METHOD"] == "POST") {
    include('config/constants.php');   
    
    $username = $_POST["username"]; 
    $password = $_POST["password"]; 
    $cpassword = $_POST["cpassword"];
    $customer_name = $_POST["customer_name"];
    $customer_email = $_POST["customer_email"];
    $customer_contact = $_POST["customer_contact"];
    $customer_address = $_POST["customer_address"];
    
    // Check if username already exists
    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $sql);
    $num = mysqli_num_rows($result); 
    
    if($num == 0) {
        if($password == $cpassword) {
            // Hash the password before storing
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Use prepared statement to prevent SQL injection
            $stmt = $conn->prepare("INSERT INTO users (username, password, customer_name, customer_email, customer_contact, customer_address, created_at) VALUES (?, ?, ?, ?, ?, ?, current_timestamp())");
            $stmt->bind_param("ssssss", $username, $hashed_password, $customer_name, $customer_email, $customer_contact, $customer_address);
            
            if ($stmt->execute()) {
                $showAlert = true;
            } else {
                $showError = "Error: " . $stmt->error;
            }
            $stmt->close();
        } else { 
            $showError = "Passwords do not match"; 
        }      
    } else {
        $exists = "Username not available"; 
    }
    
    mysqli_close($conn);
}
?>
        
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Register - Restaurant Website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Your existing CSS styles here */
    </style>
</head>
        
<body>
    <!-- Navbar Section -->
    <section class="navbar-section">
        <div class="container">
            <div class="logo text-center">
                <a href="http://localhost/food-order/" title="Logo">
                    <img src="images/logo.png" alt="Restaurant Logo" class="img-responsive">
                </a>
            </div>
            <div class="clearfix"></div>
        </div>
    </section>
        
    <?php
        if($showAlert) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> Your account is now created and you can <a href="login.php">login</a>.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>'; 
        }
        
        if($showError) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> '. $showError.'
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>'; 
        }
            
        if($exists) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> '. $exists.'
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>'; 
        }
    ?>
        
    <div class="container">
        <div class="register-container">
            <div class="register-header">
                <h2>Create Your Account</h2>
                <p>Join us today to start ordering delicious food!</p>
            </div>
            
            <form action="" method="post">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="username" class="required-field">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="customer_name" class="required-field">Full Name</label>
                            <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="password" class="required-field">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <small class="form-text">Minimum 8 characters</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="cpassword" class="required-field">Confirm Password</label>
                            <input type="password" class="form-control" id="cpassword" name="cpassword" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="customer_email" class="required-field">Email</label>
                            <input type="email" class="form-control" id="customer_email" name="customer_email" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="customer_contact" class="required-field">Phone</label>
                            <input type="tel" class="form-control" id="customer_contact" name="customer_contact" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="customer_address" class="required-field">Address</label>
                    <textarea name="customer_address" class="form-control" id="customer_address" required></textarea>
                </div>
                
                <div class="form-group mt-4">
                    <button type="submit" class="btn btn-register">
                        <i class="fas fa-user-plus"></i> Create Account
                    </button>
                </div>
                
                <div class="login-link">
                    <p>Already have an account? <a href="login.php">Login here</a></p>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php include('partials-front/footer.php'); ?>
</body>
</html>