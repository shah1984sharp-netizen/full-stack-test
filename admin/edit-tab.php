<?php
include('../config/db.php');

$id = $_GET['id'];

$tab = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tabs WHERE id=$id"));

if(isset($_POST['update'])) {

    $title = $_POST['title'];

    mysqli_query($conn, "UPDATE tabs SET title='$title' WHERE id=$id");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Tab</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

</head>

<body>

<div class="container mt-5">

<h2>Edit Tab</h2>

<form method="POST">

    <div class="mb-3">
        <label>Tab Title</label>
        <input type="text" name="title" value="<?php echo $tab['title']; ?>" class="form-control">
    </div>

    <button type="submit" name="update" class="btn btn-warning">Update</button>

</form>

</div>

</body>
</html>