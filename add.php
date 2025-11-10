<?php
include 'db.php';

if (isset($_POST['submit'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $major = $_POST['major'];
  $age = $_POST['age'];
  $photo = $_FILES['photo']['name'];
  $target = 'uploads/' . basename($photo);

  if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
    $sql = "INSERT INTO students (name, email, major, age, photo) 
            VALUES ('$name', '$email', '$major', '$age', '$photo')";
    mysqli_query($conn, $sql);
    header('Location: index.php');
  } else {
    echo "File upload failed!";
  }
}
?>

<h2>Add Student</h2>
<form method="POST" enctype="multipart/form-data">
  Name: <input type="text" name="name" required><br>
  Email: <input type="email" name="email" required><br>
  Major: <input type="text" name="major" required><br>
  Age: <input type="number" name="age" required><br>
  Photo: <input type="file" name="photo" required><br>
  <button type="submit" name="submit">Save</button>
</form>
