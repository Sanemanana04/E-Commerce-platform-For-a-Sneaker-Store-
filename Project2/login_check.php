<?php

session_start();
require_once "db_login.php";

if(isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $username=$_POST['username'];
    $cellphone=$_Post['cellphone_number'];

    try {
    
        // Check if the email exists in the database
        $email_check_query = "SELECT * FROM users WHERE username = :username";
        $stmt = $conn->prepare($email_check_query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // If user not found
        if(!$result) {
            $_SESSION['error'] = 'Incorrect Username or Password';
            header("Location: login.php");
            exit();
        }
        
        // Verify the password
        if($password== $result['password']){
            if($result['username']=="admin@kickskorner123" )
            {
                 // Login successful
            $_SESSION['username'] = $result['username'];

             header("location:adminhome.html");
            
        }
            else{
            // Login successful
        
            $_SESSION['username'] = $result['username'];
          
               header("location:userhome.html");
               
            }

            exit();
        } else {
            // Password incorrect
            $_SESSION['error'] = 'Incorrect Password';
            header("Location: login.php");
            exit();
        }
    } catch(PDOException $e) {
        $_SESSION['error'] = "Database error: " . $e->getMessage();
        header("Location: login.php");
        exit();
    }
}
?>

