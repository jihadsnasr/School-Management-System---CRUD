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
    <h2>Delete Student</h2>
    <form action="deleteEnroll.php" method='post'>
        <label for="cid">Course ID:</label>
        <input type="number" name='idC' required> <br>
        <label for="studentid">Student ID:</label>
        <input type="number" name='idS' required> <br>
        <input type="submit" name='submit' value='Delete'>
    </form>
    <a href="index.php">Main Page</a>
    <script src='script2.js'></script>
</body>
</html>

<?php

    if(isset($_POST['submit'])){

        include("db.php");
        $idS = $_POST['idS'];
        $idC = $_POST['idC'];
        
        
        $sql3 = "select * from enrolls where idS='$idS' and idC='$idC'";
        $res = mysqli_query($conn, $sql3);
        $resOfRes = mysqli_num_rows($res);
        if($resOfRes){
        
        $sql = "delete from enrolls where idS='$idS' and idC='$idC'";



        if(mysqli_query($conn, $sql)){
            echo "Deleted successfully";
        }
        else{
            echo "ERROR: " + mysqli_error($conn);
            exit();
        }
        }
        else{
            echo "No enrollment with idS {$idS} and idC {$idC}";
        }
    }

?>