<?php

// Include the database connection file
require_once "regconfig.php";

// Check if the registration form was submitted
if(isset($_POST['register']))
{
    // Start the session
    session_start();

    // Get the user input from the form
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $cellphone_number=$_POST['cellphone_number'];

    // Check if the email already exists in the database
    $email_check_query = "SELECT * FROM `users` WHERE `email`=:email";
    $stmt = $conn->prepare($email_check_query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    // If the email already exists, display an error message and redirect to the registration page
    if($stmt->rowCount() > 0)
    {  
        $_SESSION['error'] = 'this email address already exists';
        header("Location: login.php");
        exit();
    }

    /* If the password is less than 8 characters, 
       display an error message and redirect to the registration page */
    if( strlen($password) < 8 )
    {
        $_SESSION['error'] = 'Password must be at least 8 characters long';
        header("Location: login.php");
        exit();
    }
    
    // Clear any existing error messages
    unset($_SESSION['error']);

    // Attempt to insert the user data into the database
    try{

        $stmt = $conn->prepare("INSERT INTO `users`(`username`,`cellphone_number`, `email`, `password`) 
        VALUES (:username,:cellphone_number,:email,:password)");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':cellphone_number', $cellphone_number);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);
        $stmt->execute();
        $conn = null;

        // Redirect to the login page
        header('Location: login.php ');

    /* If an error occurs during the insert, 
       display an error message and redirect to the registration page */
    }catch(PDOException $ex){

        $_SESSION['error'] = 'Unable to register, Please try again later.';
        header("Location: login.php");
        unset($_SESSION['error']);
        exit();

    }

}

?>