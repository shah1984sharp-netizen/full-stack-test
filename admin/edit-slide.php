<?php

include('../config/db.php');

$id = $_GET['id'];

$slide = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM slides WHERE id=$id")
);

$tabs = mysqli_query($conn, "SELECT * FROM tabs");

if(isset($_POST['update'])) {

    $tab_id = $_POST['tab_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    if($_FILES['image']['name'] != "") {

        $image = $_FILES['image']['name'];

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../uploads/".$image
        );

        mysqli_query($conn,
        "UPDATE slides
         SET tab_id='$tab_id',
             title='$title',
             description='$description',
             image='$image'
         WHERE id=$id");

    } else {

        mysqli_query($conn,
        "UPDATE slides
         SET tab_id='$tab_id',
             title='$title',
             description='$description'
         WHERE id=$id");
    }

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Slide</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

</head>

<body>

<div class="container mt-5">

<h2>Edit Slide</h2>

<form method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        <label>Select Tab</label>

        <select name="tab_id" class="form-control">

        <?php while($tab = mysqli_fetch_assoc($tabs)) { ?>

            <option value="<?php echo $tab['id']; ?>"

            <?php
            if($tab['id'] == $slide['tab_id']) echo "selected";
            ?>

            >
            <?php echo $tab['title']; ?>
            </option>

        <?php } ?>

        </select>
    </div>

    <div class="mb-3">
        <label>Slide Title</label>

        <input type="text"
        name="title"
        value="<?php echo $slide['title']; ?>"
        class="form-control">
    </div>

    <div class="mb-3">
        <label>Description</label>

        <textarea name="description"
        class="form-control"><?php echo $slide['description']; ?></textarea>
    </div>

    <div class="mb-3">

        <label>Current Image</label><br>

        <img src="../uploads/<?php echo $slide['image']; ?>" width="120">

    </div>

    <div class="mb-3">
        <label>Change Image</label>

        <input type="file" name="image" class="form-control">
    </div>

    <button name="update" class="btn btn-warning">Update</button>

</form>

</div>

</body>
</html>