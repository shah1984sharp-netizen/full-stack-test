<?php include('../config/db.php'); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body>

<div class="container mt-5">

    <h2 class="mb-4">Admin Dashboard</h2>

    <a href="add-tab.php" class="btn btn-primary">Add Tab</a>
    <a href="add-slide.php" class="btn btn-success">Add Slide</a>

    <hr>

    <!-- Tabs Section -->

    <h4>Tabs</h4>

    <table class="table table-bordered">

        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Action</th>
        </tr>

        <?php
        $tabs = mysqli_query($conn, "SELECT * FROM tabs");

        while($tab = mysqli_fetch_assoc($tabs)) {
        ?>

        <tr>
            <td><?php echo $tab['id']; ?></td>
            <td><?php echo $tab['title']; ?></td>
            <td>
                <a href="edit-tab.php?id=<?php echo $tab['id']; ?>"
                class="btn btn-warning btn-sm">Edit</a>

                <a href="delete-tab.php?id=<?php echo $tab['id']; ?>"
                class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>

        <?php } ?>

    </table>

    <hr>

    <!-- Slides Section -->

    <h4>Slides</h4>

    <table class="table table-bordered">

        <tr>
            <th>ID</th>
            <th>Tab</th>
            <th>Title</th>
            <th>Description</th>
            <th>Image</th>
            <th>Action</th>
        </tr>

        <?php
        $slides = mysqli_query($conn,
        "SELECT slides.*, tabs.title as tabname
         FROM slides
         JOIN tabs ON slides.tab_id = tabs.id");

        while($slide = mysqli_fetch_assoc($slides)) {
        ?>

        <tr>
            <td><?php echo $slide['id']; ?></td>
            <td><?php echo $slide['tabname']; ?></td>
            <td><?php echo $slide['title']; ?></td>
            <td><?php echo $slide['description']; ?></td>

            <td>
                <img src="../uploads/<?php echo $slide['image']; ?>"
                width="60">
            </td>

            <td>

                <a href="edit-slide.php?id=<?php echo $slide['id']; ?>"
                class="btn btn-warning btn-sm">Edit</a>

                <a href="delete-slide.php?id=<?php echo $slide['id']; ?>"
                class="btn btn-danger btn-sm">Delete</a>

            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>