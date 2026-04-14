<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>(C)RUD</title>
    <style>

        body{
            display: flex;
            flex-direction: column;
            justify-content: space-evenly;
            align-items: center;
            background-color: darkcyan;
            height: 90vh;
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
        }

        form{
            border: 1px solid black;
            padding: 40px;
            background-color: darkred;
            box-shadow:2px 2px 50px black;
            font-size: xx-large;
        }


    </style>
</head>
<body>

    <h2>Add Student</h2>

    <form action="registerStudent.php" method='post'>
        <label for="name">Name:</label>
        <input type="text" name='student_name'> <br>
        <label for="email">Email:</label>
        <input type="email" name='student_email'> <br>
        <input type="submit" name='submit' value='register'>
    </form>
    <a href="index.php">Main Page</a>
</body>
</html>

<?php

if(isset($_POST['submit'])){

    include("db.php");

    if(!empty($_POST['student_name']) && !empty($_POST['student_email'])){
        $name = $_POST['student_name'];
        $email = $_POST['student_email'];

        $sql = "INSERT INTO students(name, email) values('$name', '$email');";

        if(mysqli_query($conn, $sql)){
            echo "Added successfully";
        }
        else{
            echo "ERROR" + mysqli_error($conn);
            exit();
        }
    }

    mysqli_close($conn);
}






?>