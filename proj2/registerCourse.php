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

    <h2>Add Course</h2>

    <form action="registerCourse.php" method='post'>
        <label for="title">Title:</label>
        <input type="text" name='course_title'> <br>
        <label for="credits">Credits:</label>
        <input type="number" name='course_credits'> <br>
        <input type="submit" name='submit' value='Add'>
    </form>
    <a href="index.php">Main Page</a>
</body>
</html>

<?php

if(isset($_POST['submit'])){

    include("db.php");

    if(!empty($_POST['course_title']) && !empty($_POST['course_credits'])){
        $title = $_POST['course_title'];
        $credits = $_POST['course_credits'];

        $sql = "INSERT INTO courses(title, credits) values('$title', '$credits');";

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