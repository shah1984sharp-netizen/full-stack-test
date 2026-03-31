<?php
include('../config/db.php');

$tabs = mysqli_query($conn, "SELECT * FROM tabs");

if(isset($_POST['submit'])) {

    $tab_id = $_POST['tab_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    $image = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/".$image);

    mysqli_query($conn, "INSERT INTO slides(tab_id,title,description,image)
                         VALUES('$tab_id','$title','$description','$image')");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Slide</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

</head>

<body>

<div class="container mt-5">

<h2>Add Slide</h2>

<form method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        <label>Select Tab</label>
        <select name="tab_id" class="form-control">
            <?php while($tab = mysqli_fetch_assoc($tabs)) { ?>
                <option value="<?php echo $tab['id']; ?>">
                    <?php echo $tab['title']; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Slide Title</label>
        <input type="text" name="title" class="form-control">
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Image</label>
        <input type="file" name="image" class="form-control">
    </div>

    <button name="submit" class="btn btn-success">Save</button>

</form>

</div>

</body>
</html>