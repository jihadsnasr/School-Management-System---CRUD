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

    <form action="updateEnroll.php" method='post'>
        Course ID: <input type="number" name='idC' required> <br>
        Student ID: <input type="number" name='idS' required> <br>

        New Course ID: <input type="number" name='idCn' required> <br>        

        <input type="submit" name='submit' value='Update'>
    </form>
    <a href="index.php">Main Page</a>
</body>
</html>

<?php

    if(isset($_POST['submit'])){

        include("db.php");

        $idC = $_POST['idC'];
        $idS = $_POST['idS'];

        $sq = "select idS, idC from enrolls";

        $re = mysqli_query($conn, $sq);
        $c1 = 0;
        while($rr = mysqli_fetch_assoc($re)){
            if($rr['idS']==$idS and $rr['idC']==$idC){
                $c1++;
                break;
            }
        }

        if($c1 == 0){
            echo "No such enrollment.";
            exit();
        }

        $idCn = $_POST['idCn'];
        



        $sql3 = "select * from enrolls where idC='$idC' and idS='$idS'";
        $res = mysqli_query($conn, $sql3);
        $resOfRes = mysqli_num_rows($res);
        if($resOfRes){
        
            $idCn = $_POST['idCn'];
            

            $sql = "select * from enrolls where idC='$idC' and idS='$idS';";

            $result = mysqli_query($conn, $sql);
            echo "<h4>Old data</h4>";
            echo "<table border='1px'><tr><th>idS</th><th>idC</th><th>Date</th></tr>";
            while($row = mysqli_fetch_row($result)){

                echo "<tr><th>{$row[0]}</th><th>{$row[1]}</th><th>$row[2]</th></tr>";
            }
            echo "</table>";

            $sql2 = "update enrolls set idC='$idCn' where idC='$idC' and idS='$idS';";

            if(!mysqli_query($conn, $sql2)){
                echo "Error: ".mysqli_error($conn);
                exit();
            }

            $sql3 = "select * from enrolls where idC='$idCn' and idS='$idS';";

            $result2 = mysqli_query($conn, $sql3);
            echo "<h4>New data</h4>";
            echo "<table border='1px'><tr><th>Title</th><th>Credit</th><th>Date</th></tr>";
            while($row = mysqli_fetch_row($result2)){

                echo "<tr><th>{$row[0]}</th><th>{$row[1]}</th><th>{$row[2]}</th></tr>";
            }
            echo "</table>";
        }
        else{
            echo "<span style='color:red;'>There is no id {$id}</span>";
        }
        mysqli_close($conn);
    }

?>