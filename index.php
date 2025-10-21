<?php
$connect = mysqli_connect("localhost", "root", "", "student_grades");

if (!$connect) {
  die("Connection failed: " . mysqli_connect_error());
}

// CREATE
if (isset($_POST['add'])) {
  $name = $_POST['name'];
  $subject = $_POST['subject'];
  $grade = $_POST['grade'];

  mysqli_query($connect, "INSERT INTO students (name, subject, grade) VALUES ('$name','$subject','$grade')");
}

// DELETE
if (isset($_GET['delete'])) {
  $id = $_GET['delete'];
  mysqli_query($connect, "DELETE FROM students WHERE id=$id");
}

// READ (fetch data)
$result = mysqli_query($connect, "SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Simple Grading System</title>
  <link rel="stylesheet" href="index.css">
  <style>
    body { font-family: Arial; margin: 40px; background-color: #f5f8ff; }
    h2 { color: #333; }

    table { 
      border-collapse: collapse; 
      width: 80%; 
      margin-top: 20px;
      background: #fff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    th, td { 
      border: 1px solid #ddd; 
      padding: 10px; 
      text-align: center; 
    }

    th { 
      background-color: #007bff; 
      color: white; 
      font-weight: bold;
    }

    tr:nth-child(even) { background-color: #f9f9f9; }

    form { 
      margin-bottom: 20px; 
      background-color: white;
      padding: 15px;
      border-radius: 8px;
      width: fit-content;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    input[type="text"], input[type="number"] {
      padding: 8px;
      border-radius: 5px;
      border: 1px solid #aaa;
      margin-right: 10px;
    }

    button, .btn {
      border: none;
      padding: 8px 14px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      color: white;
    }

    button[name="add"] {
      background-color: #28a745;
    }
    button[name="add"]:hover {
      background-color: #218838;
    }

    .btn-edit {
      background-color: #007bff;
      text-decoration: none;
    }
    .btn-edit:hover {
      background-color: #0056b3;
    }

    .btn-delete {
      background-color: #dc3545;
      text-decoration: none;
    }
    .btn-delete:hover {
      background-color: #b02a37;
    }

  </style>
</head>
<body>

<h2>📘 Student Grading System</h2>

<form method="POST">
  <input type="text" name="name" placeholder="Student Name" required>
  <input type="text" name="subject" placeholder="Subject" required>
  <input type="number" step="0.01" name="grade" placeholder="Grade" required>
  <button type="submit" name="add">Add</button>
</form>

<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Subject</th>
    <th>Grade</th>
    <th>Remarks</th>
    <th>Actions</th>
  </tr>

  <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= $row['name'] ?></td>
      <td><?= $row['subject'] ?></td>
      <td><?= $row['grade'] ?></td>
      <td><?= ($row['grade'] >= 75) ? 'Passed' : 'Failed' ?></td>
      <td>
        <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-edit">✏️ Edit</a>
        <a href="index.php?delete=<?= $row['id'] ?>" class="btn btn-delete" onclick="return confirm('Delete this record?')">🗑️ Delete</a>
      </td>
    </tr>
  <?php } ?>
</table>

</body>
</html>