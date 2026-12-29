<?php include('partials-front/menu.php'); ?>

<section class="categories">
    <div class="container">
        <h2 class="text-center">Explore Foods</h2>

        <?php 
        // Ensure database connection exists
        if (!$conn) {
            die("<div class='error'>Database connection failed: " . mysqli_connect_error() . "</div>");
        }

        // Fetch active categories
        $sql = "SELECT * FROM tbl_category WHERE active='Yes'";
        $res = mysqli_query($conn, $sql);

        // Check query execution
        if (!$res) {
            die("<div class='error'>Query failed: " . mysqli_error($conn) . "</div>");
        }

        // Check if categories exist
        if (mysqli_num_rows($res) > 0) {
            while ($row = mysqli_fetch_assoc($res)) {
                $id = $row['id'];
                $title = $row['title'];
                $image_name = $row['image_name'];
                ?>

                <a href="<?php echo SITEURL; ?>category-foods.php?category_id=<?php echo $id; ?>">
                    <div class="box-3 float-container">
                        <?php if (!empty($image_name)) { ?>
                            <img src="<?php echo SITEURL; ?>images/category/<?php echo $image_name; ?>" alt="<?php echo $title; ?>" class="img-responsive img-curve">
                        <?php } else { ?>
                            <div class='error'>Image not found.</div>
                        <?php } ?>
                        <h3 class="float-text text-white"><?php echo htmlspecialchars($title); ?></h3>
                    </div>
                </a>

            <?php
            }
        } else {
            echo "<div class='error'>No categories found.</div>";
        }
        ?>

        <div class="clearfix"></div>
    </div>
</section>

<?php include('partials-front/footer.php'); ?>