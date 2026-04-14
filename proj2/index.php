<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School db</title>
    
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
        
        .bigContainer{

            display: flex;
            
        }

        .container{
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-color: darkred;
            border: 1px solid black;
            border-radius: 10px;
            padding: 40px;
            margin: 50px;
            box-shadow:3px 3px 50px black;
            font-size: xx-large;
            color:white;            
        }
        h3{
            text-decoration: underline;
        }
        a{
            color:blue;
        }
        .footer{
            display: flex;
            justify-content: space-evenly;
            align-items: center;
            width: 60%;
            height: 100px;
            background-color: darkred;
            border-radius: 10px;
            border: 1px solid black;
            box-shadow: black 1px 1px 2px;
            font-size: x-large;
           
        }

        img{
            width: 50px;
            height: 50px;
        }
    </style>
</head>
<body>
    
    <script type="module">
        import { fairyDustCursor } from "https://unpkg.com/cursor-effects@latest/dist/esm.js";

        new fairyDustCursor();
        window.addEventListener("load", (event) => {
            new cursoreffects.ghostCursor();
        });
    </script>   
    <div class='bigContainer'>
    <div class='container'>

        <h3>Students</h3>
        <a href='registerStudent.php'>Create</a>
        <a href="displayStudents.php">Read</a>
        <a href="updateStudent.php">Update</a>
        <a href="deleteStudent.php">Delete</a>
    </div>

    <div class='container'>

        <h3>Courses</h3>
        <a href='registerCourse.php'>Create</a>
        <a href="displayCourses.php">Read</a>
        <a href="updateCourse.php">Update</a>
        <a href="deleteCourse.php">Delete</a>
    </div>

    <div class='container'>

        <h3>Enroll</h3>
        <a href='createEnroll.php'>Create</a>
        <a href="displayEnrolls.php">Read</a>
        <a href="updateEnroll.php">Update</a>
        <a href="deleteEnroll.php">Delete</a>
    </div>
    </div>
    <div class='footer' id='ft1'>
        <div><a href="https://mail.google.com"><img src="https://cdn-icons-png.flaticon.com/512/732/732026.png" alt=""><br>Email</a></div>
        
        <div><a href="https://www.google.com"><img src="https://i.pinimg.com/originals/86/c3/05/86c30529904c3a992eb7241299e5f3e5.png" alt=""><br>Website</a></div>

        <div><a href="https://www.phone.com/"><img src="https://icons.veryicon.com/png/o/miscellaneous/heg-main-function-icon/phone-98.png" alt=""><br>Phone</a></div>
    </div>

    <script src="https://unpkg.com/cursor-effects@latest/dist/browser.js"></script>
</body>
</html>