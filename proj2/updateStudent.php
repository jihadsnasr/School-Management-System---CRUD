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

    <form action="updateStudent.php" method='post'>
        <label for="student_id">Enter Student ID:</label>
        <input type="text" name='student_id' required> <br>
        <label for="new_name">New Name:</label>
        <input type="text" name='new_name' required><br>
        <label for="new_email">New Email:</label>
        <input type="email" name='new_email' required>
        <input type="submit" name='submit' value='Update'>
    </form>
    <a href="index.php">Main Page</a>
</body>
</html>

<?php

    if(isset($_POST['submit'])){

        include("db.php");

        $id = $_POST['student_id'];

        $sql3 = "select * from students where idS='$id'";
        $res = mysqli_query($conn, $sql3);
        $resOfRes = mysqli_num_rows($res);
        if($resOfRes){
        
            $name = $_POST['new_name'];
            $email = $_POST['new_email'];

            $sql = "select name, email from students where idS='$id';";

            $result = mysqli_query($conn, $sql);
            echo "<h4>Old data</h4>";
            echo "<table border='1px'><tr><th>Name</th><th>Email</th></tr>";
            while($row = mysqli_fetch_row($result)){

                echo "<tr><th>{$row[0]}</th><th>{$row[1]}</th></tr>";
            }
            echo "</table>";

            $sql2 = "update students set name='$name', email='$email' where idS='$id';";

            if(!mysqli_query($conn, $sql2)){
                echo "Error: ".mysqli_error($conn);
                exit();
            }

            $sql3 = "select name, email from students where idS='$id';";

            $result2 = mysqli_query($conn, $sql3);
            echo "<h4>New data</h4>";
            echo "<table border='1px'><tr><th>Name</th><th>Email</th></tr>";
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