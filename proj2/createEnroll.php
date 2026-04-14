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

    <form action="createEnroll.php" method='post'>
        <label for="cid">Course ID:</label>
        <input type="number" name='course_id' required> <br>
        <label for="studentid">Student ID:</label>
        <input type="number" name='student_id' required> <br>
        <input type="submit" name='submit' value='Add'>
    </form>
    <a href="index.php">Main Page</a>

</body>
</html>
<?php

if(isset($_POST['submit'])){

    include("db.php");

    if(!empty($_POST['course_id']) && !empty($_POST['student_id'])){
        $idC = $_POST['course_id'];
        $idS = $_POST['student_id'];

        $sql1 = "select idC from courses";

        $result1 = mysqli_query($conn, $sql1);
        $c = 0;
        while($row = mysqli_fetch_assoc($result1)){
            if($idC == $row['idC']){
                $c++;
                break;
            }                
        }
        if($c==0){
            echo "No course id {$idC}";
            exit();
        }

        $sql2 = "select idS from students";
        $result2 = mysqli_query($conn, $sql2);
        $v = 0;
        while($row2 = mysqli_fetch_assoc($result2)){
            if($idS == $row2['idS']){
                $v++;
                break;
            }                
        }
        if($v==0){
            echo "No student id {$idS}";
            exit();
        }


        $sql3 = "select idS, idC from enrolls";
        
        $result3 = mysqli_query($conn, $sql3);
        $ct = 0;
        while($row3 = mysqli_fetch_assoc($result3)){
            if($idS == $row3['idS'] && $idC==$row3['idC']){
                $ct++;
                break;
            }                
        }
        if($ct>0){
            echo "Already enrolled.";
            exit();
        }
        

        $sql = "INSERT INTO enrolls(idS, idC) values('$idS', '$idC');";

        if(mysqli_query($conn, $sql))
            echo "Added successfully";
        
        else{
            echo "ERROR" + mysqli_error($conn);
            exit();
        }
    }

    mysqli_close($conn);
}

?>