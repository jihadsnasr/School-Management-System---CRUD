<?php

    $conn = mysqli_connect("localhost", "root", "", "schooldb");

    if(!$conn){
        die("Error".mysqli_connect_error());
    }


?>