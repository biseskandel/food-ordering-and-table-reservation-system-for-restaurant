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
    select {
        width: 100%;
        padding: 10px;
        border: 2px solid #ddd;
        border-radius: 5px;
        font-size: 16px;
        transition: all 0.3s;
    }
    input[type="text"]:focus {
        border-color: #6c5ce7;
        outline: none;
        box-shadow: 0 0 0 3px rgba(108, 92, 231, 0.2);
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
        <h1>Add New Category</h1>

        <br><br>

        <?php 
            if(isset($_SESSION['add'])) {
                echo $_SESSION['add'];
                unset($_SESSION['add']);
            }

            if(isset($_SESSION['upload'])) {
                echo $_SESSION['upload'];
                unset($_SESSION['upload']);
            }
        ?>

        <br><br>

        <!-- Add Category Form Starts -->
        <form action="" method="POST" enctype="multipart/form-data" id="categoryForm">
            <table class="tbl-30">
                <tr>
                    <td>Title: </td>
                    <td>
                        <input type="text" name="title" id="title" placeholder="Enter category title" required>
                        <div class="error-message" id="titleError">Category title already exists</div>
                    </td>
                </tr>

                <tr>
                    <td>Select Image: </td>
                    <td>
                        <input type="file" name="image" id="imageUpload" accept="image/*">
                        <br>
                        <img id="previewImage" src="#" alt="Preview Image">
                    </td>
                </tr>

                <tr>
                    <td>Featured: </td>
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
                    <td>Active: </td>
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
                        <input type="submit" name="submit" value="Add Category" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>
        <!-- Add Category Form Ends -->

        <?php 
            // Check whether the Submit Button is Clicked or Not
            if(isset($_POST['submit'])) {
                // Validate and sanitize inputs
                $title = trim($_POST['title']);
                
                // Check if category title already exists
                $check_sql = "SELECT id FROM tbl_category WHERE title = ?";
                $check_stmt = mysqli_prepare($conn, $check_sql);
                mysqli_stmt_bind_param($check_stmt, "s", $title);
                mysqli_stmt_execute($check_stmt);
                mysqli_stmt_store_result($check_stmt);
                
                if(mysqli_stmt_num_rows($check_stmt) > 0) {
                    $_SESSION['add'] = "<div class='error'>Category title already exists. Please choose a different title.</div>";
                    header('location:'.SITEURL.'admin/add-category.php');
                    exit();
                }
                
                // For Radio input, we need to check whether the button is selected or not
                $featured = isset($_POST['featured']) ? $_POST['featured'] : "No";
                $active = isset($_POST['active']) ? $_POST['active'] : "No";
                $image_name = "";

                // Check whether the image is selected or not and set the value for image name accordingly
                if(isset($_FILES['image']['name']) && $_FILES['image']['name'] != "") {
                    // Validate image file
                    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
                    $file_name = $_FILES['image']['name'];
                    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                    
                    if(!in_array($file_ext, $allowed_extensions)) {
                        $_SESSION['upload'] = "<div class='error'>Invalid image format. Only JPG, JPEG, PNG, GIF are allowed.</div>";
                        header('location:'.SITEURL.'admin/add-category.php');
                        exit();
                    }
                    
                    // Auto Rename our Image
                    $image_name = "Food_Category_".time().'_'.rand(000, 999).'.'.$file_ext;
                    
                    $source_path = $_FILES['image']['tmp_name'];
                    $destination_path = "../images/category/".$image_name;

                    // Finally Upload the Image
                    $upload = move_uploaded_file($source_path, $destination_path);

                    // Check whether the image is uploaded or not
                    if($upload == false) {
                        $_SESSION['upload'] = "<div class='error'>Failed to Upload Image.</div>";
                        header('location:'.SITEURL.'admin/add-category.php');
                        exit();
                    }
                }

                // Create SQL Query to Insert Category into Database using prepared statement
                $sql = "INSERT INTO tbl_category SET 
                    title = ?,
                    image_name = ?,
                    featured = ?,
                    active = ?";
                
                $stmt = mysqli_prepare($conn, $sql);
                if($stmt) {
                    mysqli_stmt_bind_param($stmt, "ssss", $title, $image_name, $featured, $active);
                    $res = mysqli_stmt_execute($stmt);
                    
                    if($res) {
                        $_SESSION['add'] = "<div class='success'>Category Added Successfully.</div>";
                        header('location:'.SITEURL.'admin/manage-category.php');
                        exit();
                    } else {
                        $_SESSION['add'] = "<div class='error'>Failed to Add Category.</div>";
                        header('location:'.SITEURL.'admin/add-category.php');
                        exit();
                    }
                } else {
                    $_SESSION['add'] = "<div class='error'>Database Error.</div>";
                    header('location:'.SITEURL.'admin/add-category.php');
                    exit();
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

    // Check for duplicate category title using AJAX
    document.getElementById('title').addEventListener('blur', function() {
        const titleInput = this;
        const titleError = document.getElementById('titleError');
        const title = titleInput.value.trim();
        
        if(title.length > 0) {
            fetch('check_category_title.php?title=' + encodeURIComponent(title))
                .then(response => response.json())
                .then(data => {
                    if(data.exists) {
                        titleInput.classList.add('input-error');
                        titleError.style.display = 'block';
                    } else {
                        titleInput.classList.remove('input-error');
                        titleError.style.display = 'none';
                    }
                });
        }
    });

    // Form validation
    document.getElementById('categoryForm').addEventListener('submit', function(event) {
        const titleInput = document.getElementById('title');
        const titleError = document.getElementById('titleError');
        
        // If the title has error class, prevent form submission
        if(titleInput.classList.contains('input-error')) {
            event.preventDefault();
            titleError.style.display = 'block';
            titleInput.focus();
        }
    });
</script>

<?php include('partials/footer.php'); ?>