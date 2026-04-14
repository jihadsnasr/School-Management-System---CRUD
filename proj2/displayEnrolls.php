<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>C(R)UD</title>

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
        #tbl{

            border: 1px solid black;
            background-color: darkred;
            margin:10px;
            border-radius: 5px;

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
    <h2>Courses Database Table</h2>
    <?php

        include("db.php");


        $sql = "select * from enrolls";

        $result = mysqli_query($conn, $sql);
        echo "<table id='tbl'><tr><th>Student ID</th><th>Course ID</th><th>Registration Date</th></tr>";
        while($row = mysqli_fetch_row($result)){

            echo "<tr><th>{$row[0]}</th><th>{$row[1]}</th><th>{$row[2]}</th></tr>";

        }

        echo "</table>";




        mysqli_close($conn);

    ?>

    <a href="index.php">Main Page</a>

</body>
</html>