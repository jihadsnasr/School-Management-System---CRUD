<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CR(U)D</title>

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

        table{

            border: 1px solid black;
            background-color: darkred;
            margin:10px;
            border-radius: 5px;

        }

        form{
            border: 1px solid black;
            background-color: darkred;
            margin:10px;
            border-radius: 5px;
            padding: 50px;
        }
        tr{
            border: 1px solid black;
            padding: 10px;
        }
        th{
            border: 1px solid black;
            padding: 10px;
        }
        td{
            border: 1px solid black;
            padding: 10px;
        }
    </style>

</head>
<body>

    <form action="updateCourse.php" method='post'>
        <label for="courseid">Enter Course ID:</label>
        <input type="text" name="course_id" required> <br>
        <label for="newtitle">New title:</label>
        <input type="text" name='new_title' required><br>
        <label for="newcredit">New credit:</label>
        <input type="number" name='new_credit' required>
        <input type="submit" name='submit' value='Update'>
    </form>
    <a href="index.php">Main Page</a>
</body>
</html>

<?php

    if(isset($_POST['submit'])){

        if($_POST['new_credit'] < 0){
            echo "<span style='color:red;'>Credits can't be negative.</span>";
            exit();
        }

        include("db.php");

        $id = $_POST['course_id'];

        $sql3 = "select * from courses where idC='$id'";
        $res = mysqli_query($conn, $sql3);
        $resOfRes = mysqli_num_rows($res);
        if($resOfRes){
        
            $title = $_POST['new_title'];
            $credit = $_POST['new_credit'];

            $sql = "select title, credits from courses where idC='$id';";

            $result = mysqli_query($conn, $sql);
            echo "<h4>Old data</h4>";
            echo "<table border='1px'><tr><th>Title</th><th>Credit</th></tr>";
            while($row = mysqli_fetch_row($result)){

                echo "<tr><th>{$row[0]}</th><th>{$row[1]}</th></tr>";
            }
            echo "</table>";

            $sql2 = "update courses set title='$title', credits='$credit' where idC='$id';";

            if(!mysqli_query($conn, $sql2)){
                echo "Error: ".mysqli_error($conn);
                exit();
            }

            $sql3 = "select title, credits from courses where idC='$id';";

            $result2 = mysqli_query($conn, $sql3);
            echo "<h4>New data</h4>";
            echo "<table border='1px'><tr><th>Title</th><th>Credit</th></tr>";
            while($row = mysqli_fetch_row($result2)){

                echo "<tr><th>{$row[0]}</th><th>{$row[1]}</th></tr>";
            }
            echo "</table>";
        }
        else{
            echo "<span style='color:red;'>There is no id {$id}</span>";
        }
        mysqli_close($conn);
    }

?>