<?php
include('../config/constants.php');

if(isset($_GET['title'])) {
    $title = trim($_GET['title']);
    
    $sql = "SELECT id FROM tbl_category WHERE title = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $title);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    
    echo json_encode(['exists' => mysqli_stmt_num_rows($stmt) > 0]);
}
?>