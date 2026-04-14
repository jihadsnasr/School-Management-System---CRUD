<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRU(D)</title>

    <style>
        body{
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content:space-evenly;
            height: 100vh;
            background-color: darkcyan;
            font-family:'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
            font-size: x-large;
        }

        form{
            border: 1px solid black;
            background-color: darkred;            
            border-radius: 5px;
            padding: 50px;
        }
       
    </style>
</head>
<body>
    <h2>Delete Course</h2>
    <form action="deleteCourse.php" method='post'>
        <label for="id">Courser ID: </label>
        <input type="number" name='id_course' required>        
        <button type='submit' name='submit' onclick="return areYouSure()">Delete</button>       
    </form>
    <a href="index.php">Main Page</a>
    <script src='script2.js'></script>
</body>
</html>

<?php

    if(isset($_POST['submit'])){

        include("db.php");
        $id = $_POST['id_course'];

        $sql3 = "select * from courses where idC='$id'";
        $res = mysqli_query($conn, $sql3);
        $resOfRes = mysqli_num_rows($res);
        if($resOfRes){
        
        $sql = "delete from courses where idC='$id'";

        $sql2 = "select title from courses where idC='$id'";

        $result = mysqli_query($conn, $sql2);

        $x = mysqli_fetch_row($result);

        if(mysqli_query($conn, $sql)){
            echo "{$x[0]} was terminated.";
        }
        else{
            echo "ERROR: " + mysqli_error($conn);
            exit();
        }
        }
        else{
            echo "No course with id {$id}";
        }
    }

?>