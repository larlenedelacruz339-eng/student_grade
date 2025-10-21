<?php
$connect = mysqli_connect("localhost", "root", "", "student_grades");

$id = $_GET['id'];
$result = mysqli_query($connect, "SELECT * FROM students WHERE id=$id");
$data = mysqli_fetch_assoc($result);

// UPDATE
if (isset($_POST['update'])) {
  $name = $_POST['name'];
  $subject = $_POST['subject'];
  $grade = $_POST['grade'];

  mysqli_query($connect, "UPDATE students SET name='$name', subject='$subject', grade='$grade' WHERE id=$id");

  header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Update Grade</title>
</head>
<body>
  <h2>✏️ Update Student Grade</h2>
  <form method="POST">
    <input type="text" name="name" value="<?= $data['name'] ?>" required><br><br>
    <input type="text" name="subject" value="<?= $data['subject'] ?>" required><br><br>
    <input type="number" step="0.01" name="grade" value="<?= $data['grade'] ?>" required><br><br>
    <button type="submit" name="update">Update</button>
  </form>
</body>
</html>
