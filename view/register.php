<?php
include "../model/db.php";

// Add new student
if (isset($_POST['submit'])) {
    $name  = $_POST['name'];
    $age   = $_POST['age'];
    $marks = $_POST['marks'];
    $email = $_POST['email'];

    $sql = "INSERT INTO students (name, age, marks, email) VALUES ('$name', '$age', '$marks', '$email')";
    $conn->query($sql);
    header("Location: " . $_SERVER['PHP_SELF']); // Refresh page to show new data
}

// Delete student
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM students WHERE id = $id");
    header("Location: " . $_SERVER['PHP_SELF']);
}

// Edit student
if (isset($_POST['update'])) {
    $id    = $_POST['id'];
    $name  = $_POST['name'];
    $age   = $_POST['age'];
    $marks = $_POST['marks'];
    $email = $_POST['email'];

    $conn->query("UPDATE students SET name='$name', age='$age', marks='$marks', email='$email' WHERE id=$id");
    header("Location: " . $_SERVER['PHP_SELF']);
}

// Fetch student for editing
$edit_student = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM students WHERE id=$id");
    $edit_student = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        form { margin-bottom: 20px; }
        input { margin: 5px 0; padding: 8px; width: 250px; }
        table { border-collapse: collapse; width: 70%; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; }
        th { background: #f2f2f2; }
        a { text-decoration: none; margin: 0 5px; }
    </style>
</head>
<body>

<h2>Student Registration Form</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?php echo $edit_student['id'] ?? ''; ?>">
    <label>Name:</label>
    <input type="text" name="name" placeholder="Enter Name" required value="<?php echo $edit_student['name'] ?? ''; ?>"><br>
    <label>Age:</label>
    <input type="number" name="age" placeholder="Enter Age" required value="<?php echo $edit_student['age'] ?? ''; ?>"><br>
    <label>Marks:</label>
    <input type="number" name="marks" placeholder="Enter Marks" required value="<?php echo $edit_student['marks'] ?? ''; ?>"><br>
    <label>Email:</label>
    <input type="email" name="email" placeholder="Enter Email" required value="<?php echo $edit_student['email'] ?? ''; ?>"><br>
    <?php if ($edit_student): ?>
        <input type="submit" name="update" value="Update">
        <a href="<?php echo $_SERVER['PHP_SELF']; ?>">Cancel</a>
    <?php else: ?>
        <input type="submit" name="submit" value="Submit">
    <?php endif; ?>
</form>

<h3>Student Info</h3>
<table>
    <tr>
        <th>Name</th>
        <th>Age</th>
        <th>Marks</th>
        <th>Email</th>
        <th>Actions</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM students ORDER BY id DESC");
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['name']}</td>
                    <td>{$row['age']}</td>
                    <td>{$row['marks']}</td>
                    <td>{$row['email']}</td>
                    <td>
                        <a href='?edit={$row['id']}'>Edit</a>
                        <a href='?delete={$row['id']}' onclick=\"return confirm('Are you sure?')\">Delete</a>
                    </td>
                  </tr>";
        }
    }
    ?>
</table>

</body>
</html>
