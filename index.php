<?php
include('config/db.php');

$tabs = mysqli_query($conn, "SELECT * FROM tabs");

$slides = mysqli_query($conn, "SELECT * FROM slides");
?>

<!DOCTYPE html>
<html>

<head>

    <title>WPoets Full Stack Test</title>

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="assets/css/style.css">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>

<body>

<div class="container section">

    <div class="row">

        <!-- Column 1 Tabs -->

        <div class="col-md-3 tabs">

            <?php 
                while($tab = mysqli_fetch_assoc($tabs)) { ?>

                <div class="tab-item"
                data-id="<?php echo $tab['id']; ?>">

                    <?php echo $tab['title']; ?>

                </div>

            <?php } ?>

        </div>

        <!-- Column 2 Slider -->

        <div class="col-md-5">

            <div class="slider">

                <?php while($slide = mysqli_fetch_assoc($slides)) { ?>

                    <div class="slide tab-<?php echo $slide['tab_id']; ?>"
                    data-image="<?php echo $slide['image']; ?>"
                    style="display:none;">

                        <h4><?php echo $slide['title']; ?></h4>

                        <p><?php echo $slide['description']; ?></p>

                    </div>

                <?php } ?>

                <div class="controls">

                    <button class="btn btn-primary prev">Previous</button>

                    <button class="btn btn-primary next">Next</button>

                </div>

            </div>

        </div>

        <!-- Column 3 Image -->

        <div class="col-md-4 image-box">

            <img id="mainImage"
            src="uploads/slide1.jpg">

        </div>

    </div>

</div>

<script src="assets/js/slider.js"></script>

</body>
</html>