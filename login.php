
<?php
include "functions.php";
session_start();
$pdo = pdo_connect_mysql();
$errors = [];


if (isset($_POST["login"])){
    $studentID = trim($_POST['studentID']); 
    $password = $_POST['password'];


    //validate
    if (empty($studentID)) {
        $errors[] = "Student ID is required.";
    }

    if (empty($password)){
        $errors[] = "Password is required.";
    }

    if (empty($studentID) && empty($password)){
        $errors[] = "Student and Password are required";
    }

    //login 

    if(empty($errors)){
        $stmt = $pdo->prepare("SELECT * FROM users where student_id = ?");
        
        $stmt -> execute([$studentID]);
        $user = $stmt -> fetch();


        if(!$user){
            $errors[] = "user not found";
        }else if(!password_verify($password, $user["password"])){
            $errors[] = "Incorrect password";
        }else{
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['student_id'] = $user['student_id'];
            $_SESSION['full_name'] = $user['full_name'];
              
            header("Location: dashboard.php");
            exit;
        }
    }
}
?>



<!DOCTYPE html>
<html>
<link rel="stylesheet" href="css/login.css">
<head>
    <body>
        
        <div class="border-box">
            <div class="form-box">
                <h1>LOGIN</h1>
                    <form method="POST" action="login.php">
                        <div class="form-student">
                            <input type="text" name="studentID" placeholder="Student id" inputmode="numeric" >
                        </div>

                        <div class="form-password" >
                            <input type="password" name="password" placeholder= "Password" >
                        </div>

                        <div class="btn-login" >
                            <button type="submit" class="login-submit" name="login" > Login </button>
                        </div>
                    </form>


                    <div class="register-link">
                        <p>Don't have an account? <a href="register.php">Register</a></p>
                    </div>
            </div>
        </div>
    </body>
</head>
</html>