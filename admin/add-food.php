<?php include('partials/menu.php'); ?>

<style>
    .main-content {
        background: #f8f9fa;
        padding: 30px 0;
    }
    .wrapper {
        max-width: 900px;
        margin: 0 auto;
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
    }
    h1 {
        color: #333;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #eee;
    }
    .tbl-30 {
        width: 100%;
        border-collapse: collapse;
    }
    .tbl-30 td {
        padding: 15px;
        vertical-align: top;
        border-bottom: 1px solid #eee;
    }
    .tbl-30 tr:last-child td {
        border-bottom: none;
    }
    .tbl-30 td:first-child {
        width: 25%;
        font-weight: 500;
        color: #555;
    }
    input[type="text"],
    input[type="number"],
    textarea,
    select {
        width: 100%;
        padding: 10px;
        border: 2px solid #ddd;
        border-radius: 5px;
        font-size: 16px;
        transition: all 0.3s;
    }
    input[type="text"]:focus,
    input[type="number"]:focus,
    textarea:focus,
    select:focus {
        border-color: #6c5ce7;
        outline: none;
        box-shadow: 0 0 0 3px rgba(108, 92, 231, 0.2);
    }
    textarea {
        resize: vertical;
        min-height: 100px;
    }
    input[type="file"] {
        padding: 5px;
    }
    input[type="radio"] {
        margin-right: 5px;
    }
    .radio-group {
        display: flex;
        gap: 15px;
    }
    .radio-option {
        display: flex;
        align-items: center;
    }
    #previewImage {
        max-width: 250px;
        max-height: 200px;
        margin-top: 10px;
        border-radius: 5px;
        border: 2px solid #eee;
        display: none;
    }
    .btn-secondary {
        background: #6c5ce7;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        transition: all 0.3s;
    }
    .btn-secondary:hover {
        background: #5649c0;
    }
    .error-message {
        color: #e74c3c;
        font-size: 14px;
        margin-top: 5px;
        display: none;
    }
    .input-error {
        border-color: #e74c3c !important;
    }
</style>

<div class="main-content">
    <div class="wrapper">
        <h1>Add New Food Item</h1>

        <br><br>

        <?php 
            if(isset($_SESSION['upload'])) {
                echo $_SESSION['upload'];
                unset($_SESSION['upload']);
            }
        ?>

        <form action="" method="POST" enctype="multipart/form-data" id="foodForm">
            <table class="tbl-30">
                <tr>
                    <td>Title:</td>
                    <td>
                        <input type="text" name="title" id="title" placeholder="Enter food title" required>
                        <div class="error-message" id="titleError">Title should contain letters (no numbers only)</div>
                    </td>
                </tr>
                <tr>
                    <td>Description:</td>
                    <td>
                        <textarea name="description" id="description" cols="30" rows="5" placeholder="Enter detailed description" required></textarea>
                        <div class="error-message" id="descError">Description should contain meaningful text</div>
                    </td>
                </tr>
                <tr>
                    <td>Price:</td>
                    <td>
                        <input type="number" name="price" id="price" min="1" step="1" placeholder="Enter price (whole numbers only)" required>
                        <div class="error-message" id="priceError">Price must be a whole number and greater than 0</div>
                    </td>
                </tr>
                <tr>
                    <td>Select Image:</td>
                    <td>
                        <input type="file" name="image" id="imageUpload" accept="image/*" required>
                        <br>
                        <img id="previewImage" src="#" alt="Preview Image">
                    </td>
                </tr>
                <tr>
                    <td>Category:</td>
                    <td>
                        <select name="category" id="category" required>
                            <?php 
                                $sql = "SELECT * FROM tbl_category WHERE active='Yes'";
                                $res = mysqli_query($conn, $sql);
                                $count = mysqli_num_rows($res);

                                if($count>0) {
                                    while($row=mysqli_fetch_assoc($res)) {
                                        echo "<option value='{$row['id']}'>{$row['title']}</option>";
                                    }
                                } else {
                                    echo "<option value='0'>No Category Found</option>";
                                }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Featured:</td>
                    <td>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" name="featured" id="featuredYes" value="Yes" checked>
                                <label for="featuredYes">Yes</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" name="featured" id="featuredNo" value="No">
                                <label for="featuredNo">No</label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>Active:</td>
                    <td>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" name="active" id="activeYes" value="Yes" checked>
                                <label for="activeYes">Yes</label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" name="active" id="activeNo" value="No">
                                <label for="activeNo">No</label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Add Food" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>

        <?php 
            if(isset($_POST['submit'])) {
                // Validate inputs
                $errors = [];
                
                // Title validation
                $title = trim($_POST['title']);
                if(empty($title) || preg_match('/^[0-9]+$/', $title)) {
                    $errors[] = "Title must contain letters and cannot be numbers only";
                }
                
                // Description validation
                $description = trim($_POST['description']);
                if(empty($description) || preg_match('/^[0-9]+$/', $description)) {
                    $errors[] = "Description must contain meaningful text";
                }
                
                // Price validation
                $price = $_POST['price'];
                if(!is_numeric($price) || $price <= 0 || floor($price) != $price) {
                    $errors[] = "Price must be a positive whole number";
                }
                
                // Category validation
                $category = intval($_POST['category']);
                if($category <= 0) {
                    $errors[] = "Please select a valid category";
                }
                
                // If no validation errors, proceed
                if(empty($errors)) {
                    $featured = isset($_POST['featured']) ? $_POST['featured'] : "No";
                    $active = isset($_POST['active']) ? $_POST['active'] : "No";
                    $image_name = "";
                    
                    // Handle image upload
                    if(isset($_FILES['image']['name']) && $_FILES['image']['name'] != "") {
                        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
                        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                        
                        if(in_array($ext, $allowed_extensions)) {
                            $image_name = "Food-".time().rand(1000,9999).".".$ext;
                            $dst = "../images/food/".$image_name;
                            
                            if(!move_uploaded_file($_FILES['image']['tmp_name'], $dst)) {
                                $_SESSION['upload'] = "<div class='error'>Failed to Upload Image.</div>";
                                header('location:'.SITEURL.'admin/add-food.php');
                                exit();
                            }
                        } else {
                            $_SESSION['upload'] = "<div class='error'>Invalid image format. Only JPG, JPEG, PNG, GIF are allowed.</div>";
                            header('location:'.SITEURL.'admin/add-food.php');
                            exit();
                        }
                    }
                    
                    // Prepare SQL with prepared statements
                    $sql2 = "INSERT INTO tbl_food SET 
                            title = ?,
                            description = ?,
                            price = ?,
                            image_name = ?,
                            category_id = ?,
                            featured = ?,
                            active = ?";
                    
                    $stmt = mysqli_prepare($conn, $sql2);
                    if($stmt) {
                        mysqli_stmt_bind_param($stmt, "ssisiss", $title, $description, $price, $image_name, $category, $featured, $active);
                        
                        if(mysqli_stmt_execute($stmt)) {
                            $_SESSION['add'] = "<div class='success'>Food Added Successfully.</div>";
                        } else {
                            $_SESSION['add'] = "<div class='error'>Failed to Add Food.</div>";
                        }
                        
                        mysqli_stmt_close($stmt);
                    } else {
                        $_SESSION['add'] = "<div class='error'>Database error.</div>";
                    }
                    
                    header('location:'.SITEURL.'admin/manage-food.php');
                    exit();
                } else {
                    // Display validation errors
                    foreach($errors as $error) {
                        echo "<div class='error'>$error</div>";
                    }
                }
            }
        ?>
    </div>
</div>

<script>
    // Image preview functionality
    document.getElementById('imageUpload').addEventListener('change', function(event) {
        const previewImage = document.getElementById('previewImage');
        const file = event.target.files[0];

        if(file && file.type.match('image.*')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewImage.style.display = "block";
            };
            reader.readAsDataURL(file);
        } else {
            previewImage.style.display = "none";
        }
    });

    // Form validation
    document.getElementById("foodForm").addEventListener("submit", function(event) {
        let isValid = true;
        
        // Validate Title (no numbers only)
        const titleInput = document.getElementById("title");
        const titleError = document.getElementById("titleError");
        if(/^[0-9]+$/.test(titleInput.value.trim()) || !/[a-zA-Z]/.test(titleInput.value.trim())) {
            titleInput.classList.add("input-error");
            titleError.style.display = "block";
            isValid = false;
        } else {
            titleInput.classList.remove("input-error");
            titleError.style.display = "none";
        }
        
        // Validate Description (no numbers only)
        const descInput = document.getElementById("description");
        const descError = document.getElementById("descError");
        if(/^[0-9]+$/.test(descInput.value.trim()) || !/[a-zA-Z]/.test(descInput.value.trim())) {
            descInput.classList.add("input-error");
            descError.style.display = "block";
            isValid = false;
        } else {
            descInput.classList.remove("input-error");
            descError.style.display = "none";
        }
        
        // Validate Price (no decimals, positive only)
        const priceInput = document.getElementById("price");
        const priceError = document.getElementById("priceError");
        if(priceInput.value <= 0 || !Number.isInteger(parseFloat(priceInput.value))) {
            priceInput.classList.add("input-error");
            priceError.style.display = "block";
            isValid = false;
        } else {
            priceInput.classList.remove("input-error");
            priceError.style.display = "none";
        }
        
        if(!isValid) {
            event.preventDefault();
            // Scroll to the first error
            const firstError = document.querySelector(".input-error");
            if(firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    });

    // Real-time validation for better UX
    document.getElementById("title").addEventListener("input", function() {
        const titleInput = this;
        const titleError = document.getElementById("titleError");
        if(/^[0-9]+$/.test(titleInput.value.trim()) || !/[a-zA-Z]/.test(titleInput.value.trim())) {
            titleInput.classList.add("input-error");
            titleError.style.display = "block";
        } else {
            titleInput.classList.remove("input-error");
            titleError.style.display = "none";
        }
    });

    document.getElementById("description").addEventListener("input", function() {
        const descInput = this;
        const descError = document.getElementById("descError");
        if(/^[0-9]+$/.test(descInput.value.trim()) || !/[a-zA-Z]/.test(descInput.value.trim())) {
            descInput.classList.add("input-error");
            descError.style.display = "block";
        } else {
            descInput.classList.remove("input-error");
            descError.style.display = "none";
        }
    });

    document.getElementById("price").addEventListener("input", function() {
        const priceInput = this;
        const priceError = document.getElementById("priceError");
        if(priceInput.value <= 0 || !Number.isInteger(parseFloat(priceInput.value))) {
            priceInput.classList.add("input-error");
            priceError.style.display = "block";
        } else {
            priceInput.classList.remove("input-error");
            priceError.style.display = "none";
        }
    });
</script>

<?php include('partials/footer.php'); ?>