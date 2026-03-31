<?php
include('../config/db.php');

if(isset($_POST['submit'])) {

    $title = $_POST['title'];

    mysqli_query($conn, "INSERT INTO tabs(title) VALUES('$title')");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Tab</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

</head>

<body>

<div class="container mt-5">

<h2>Add Tab</h2>

<form method="POST">

    <div class="mb-3">
        <label>Tab Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>

    <button type="submit" name="submit" class="btn btn-primary">Save</button>

</form>

</div>

</body>
</html>