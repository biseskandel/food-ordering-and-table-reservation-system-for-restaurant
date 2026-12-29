<?php include('partials-front/menu.php'); ?>

<!-- FOOD SEARCH Section Starts -->
<section class="food-search text-center">
    <div class="container">
        <form action="<?php echo SITEURL; ?>food-search.php" method="POST">
            <input type="search" name="search" placeholder="Search for Food.." required>
            <input type="submit" name="submit" value="Search" class="btn btn-primary">
        </form>
    </div>
</section>
<!-- FOOD SEARCH Section Ends -->

<?php 
if (isset($_SESSION['order'])) {
    echo "<div class='success'>" . $_SESSION['order'] . "</div>";
    unset($_SESSION['order']);
}
?>

<!-- CATEGORIES Section Starts -->
<section class="categories">
    <div class="container">
        <h2 class="text-center">Explore Foods</h2>

        <?php 
        // Fetch categories from the database
        $sql = "SELECT * FROM tbl_category WHERE active='Yes' AND featured='Yes' LIMIT 3";
        $res = mysqli_query($conn, $sql);

        if ($res && mysqli_num_rows($res) > 0) {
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
                            <div class="error">Image Not Available</div>
                        <?php } ?>
                        <h3 class="float-text text-white"><?php echo htmlspecialchars($title); ?></h3>
                    </div>
                </a>

            <?php
            }
        } else {
            echo "<div class='error'>No Categories Found.</div>";
        }
        ?>

        <div class="clearfix"></div>
    </div>
</section>
<!-- CATEGORIES Section Ends -->

<!-- FOOD MENU Section Starts -->
<section class="food-menu">
    <div class="container">
        <h2 class="text-center">Featured Foods</h2>
        <div class="food-menu-container">

            <?php 
            // Fetch featured foods
            $sql2 = "SELECT * FROM tbl_food WHERE active='Yes' AND featured='Yes' LIMIT 6";
            $res2 = mysqli_query($conn, $sql2);

            if ($res2 && mysqli_num_rows($res2) > 0) {
                while ($row = mysqli_fetch_assoc($res2)) {
                    $id = $row['id'];
                    $title = $row['title'];
                    $price = $row['price'];
                    $description = $row['description'];
                    $image_name = $row['image_name'];
                    ?>

                    <div class="food-menu-box">
                        <div class="food-menu-img">
                            <?php if (!empty($image_name)) { ?>
                                <img src="<?php echo SITEURL; ?>images/food/<?php echo $image_name; ?>" alt="<?php echo $title; ?>" class="img-responsive img-curve">
                            <?php } else { ?>
                                <div class="error">Image Not Available</div>
                            <?php } ?>
                        </div>

                        <div class="food-menu-desc">
                            <h4><?php echo htmlspecialchars($title); ?></h4>
                            <p class="food-price">₹<?php echo number_format($price, 2); ?></p>
                            <p class="food-detail"><?php echo htmlspecialchars($description); ?></p>
                            <br>
                            <a href="<?php echo SITEURL; ?>order.php?food_id=<?php echo $id; ?>" class="btn btn-primary">Order Now</a>
                        </div>
                    </div>

                <?php
                }
            } else {
                echo "<div class='error'>No Featured Foods Available.</div>";
            }
            ?>

            <div class="clearfix"></div>
        </div>

        <div class="text-center see-all-container">
            <a href="<?php echo SITEURL; ?>foods.php" class="btn-see-all">See All Foods</a>
        </div>
    </div>
</section>
<!-- FOOD MENU Section Ends -->

<?php include('partials-front/footer.php'); ?>
