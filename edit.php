<?php
include 'db.php';
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['submit'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $major = $_POST['major'];
  $age = $_POST['age'];

  if ($_FILES['photo']['name']) {
    $photo = $_FILES['photo']['name'];
    $target = 'uploads/' . basename($photo);
    move_uploaded_file($_FILES['photo']['tmp_name'], $target);
    mysqli_query($conn, "UPDATE students SET name='$name', email='$email', major='$major', age='$age', photo='$photo' WHERE id=$id");
  } else {
    mysqli_query($conn, "UPDATE students SET name='$name', email='$email', major='$major', age='$age' WHERE id=$id");
  }

  header('Location: index.php');
}
?>

<h2>Edit Student</h2>
<form method="POST" enctype="multipart/form-data">
  Name: <input type="text" name="name" value="<?= $row['name'] ?>" required><br>
  Email: <input type="email" name="email" value="<?= $row['email'] ?>" required><br>
  Major: <input type="text" name="major" value="<?= $row['major'] ?>" required><br>
  Age: <input type="number" name="age" value="<?= $row['age'] ?>" required><br>
  Current Photo: <img src="uploads/<?= $row['photo'] ?>" width="80"><br>
  Change Photo: <input type="file" name="photo"><br>
  <button type="submit" name="submit">Update</button>
</form>
