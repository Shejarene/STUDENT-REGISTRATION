<?php
require_once '../model/db.php';

if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $marks = $_POST['marks'];
    $email = $_POST['email'];


    $insert = "INSERT INTO students (name, age, marks, email) VALUES (?,?,?,?)"; 
    $stmt = $conn->prepare($insert);

    if($stmt){
        $stmt->bind_param("siis", $name, $age, $marks, $email);
        if ($stmt->execute()) {
            header("Location: ../view/register.php");
            exit();
        } else {
            echo "Error Connection " . $stmt->error;
        }
      
    }else{
      echo "Failed to prepare statement: " . $conn->error;
    }
    $conn->close();

}
  
?>