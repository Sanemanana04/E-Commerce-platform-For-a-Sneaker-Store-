<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="loginstyle.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   </head>
<body>
    <nav>
        <div class="topnav">
          <img src="sneakerwhite.png" alt="">

           <div class="nav-links" id="nav_links">
             <a href="home.html"><img src="home-page.png" alt="" >Home</a>

             <div class="nav-products">
                  <a href="home.html"><img src="footwearICON.png" alt="" >Products</a>
             </div>
             
             <a href="home.html"><img src="contact.png" alt="" >contact Us</a>
             <a href="login.php"><img src="login.png" alt="" >Log in</a>
           </div> 

           <div class="hamburger" id="hamburger">
             &#9776;
           </div>

        </div>
    </nav>
    
  <div class="container">
    <input type="checkbox" id="flip">
    <div class="cover">
      <div class="front">
        <img src="pictures\Screenshot 2025-09-14 180604.png" alt="">
        <div class="text">
          <span class="text-1">Lets put the sneaker into<br> sneaker-head</span>
          <span class="text-2">Let's get connected</span>
        </div>
      </div>
      <div class="back">
        <img class="backImg" src="pictures\Screenshot 2025-09-14 180548.png" alt="">
        <div class="text">
          <span class="text-1">Complete journeys with <br>Kicks Korner at your Korner.</span>
          <span class="text-2">Let's get started</span>
        </div>
      </div>
    </div>
    <div class="forms">
        <div class="form-content">
          <div class="login-form">
            <div class="title">Login</div>
          <form action="login_check.php" method="POST">
            <div class="input-boxes">
              <div class="input-box">
                <i class="fas fa-user"></i>
                <input type="text" name="username"  placeholder="Enter username" required>
              </div>
              <div class="input-box">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Enter your password" required>
              </div>
              
    <?php

     // display errors
        if(isset($_SESSION['error'])){
            echo '<div class="alert error"><p>'.$_SESSION['error'].'</p>
              <span class="close">&times;</span></div>';
        }

        unset($_SESSION['error']);
    
    ?>
              <div class="text"><a href="#">Forgot password?</a></div>
              <div class="button input-box">
                <input type="submit" name="login" value="Sumbit">
              </div>
              <div class="text sign-up-text">Don't have an account? <label for="flip">Sigup now</label></div>
            </div>
        </form>
      </div>

 
        <div class="signup-form">
          <div class="title">Signup</div>    
         <?php
       // display errors 
      //session_start();
         if(isset($_SESSION['error'])){
        echo '<div class="alert error"><p>'.$_SESSION['error'].'</p>
              <span class="close">&times;</span></div>';
         }

      unset($_SESSION['error']);
         ?> 

        <form action="regsubmission.php" method="POST">
            <div class="input-boxes">
              <div class="input-box">
                <i class="fas fa-user"></i>
                <input type="text" name="username" id="username" placeholder="Enter your username" required>
              </div>

              <div class="input-box">
                <i class="fas fa-envelope"></i>
                <input type="tel" name="cellphone_number" id="cellphone_number" placeholder="Enter cell number" required>
              </div>

              <div class="input-box">
                <i class="fas fa-envelope"></i>
                <input type="characters" name="email" id="email" placeholder="Enter your email" required>
              </div>

              <div class="input-box">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" placeholder="Enter your password" required>
              </div>

               <div class="input-box">
                <i class="fas fa-lock"></i>
               <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm password" required>
              </div>

              <br>
                <span id="password-error"></span>
              <br>

  
              <div class="button input-box">
                <input type="submit"name="register" id="register-button" value="Sumbit">
              </div>
              <div class="text sign-up-text">Already have an account? <label for="flip">Login now</label></div>
            </div>
      </form>
    </div>
    </div>
    </div>
  </div>
  
<script>

    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm_password');
    const passwordError = document.getElementById('password-error');
    const registerButton = document.getElementById('register-button');

// Listen for changes to the confirm password input field
confirm_password.addEventListener("keyup", function(){

// Check if the password and confirm password fields match
  if(passwordInput.value !== confirmPasswordInput.value)
  {
    // If the passwords do not match, display an error message and disable the register button
    passwordError.innerHTML = "Passwords do not match";
    registerButton.disabled = true;
  
  }
  else
  {
      // If the passwords match, clear the error message and enable the register button
    passwordError.innerHTML = "";
    registerButton.disabled = false;
  }

});


/******* close the error alert ********* */
document.querySelectorAll(".close").forEach(function(closeButton){
 
    closeButton.addEventListener('click', function(){
        closeButton.parentElement.style.display = "none";
    });

});

 document.addEventListener('DOMContentLoaded', function() {
   const hamburger = document.getElementById("hamburger");
  const navMenu = document.getElementById("nav_links");

  hamburger.addEventListener("click", () => {
  navMenu.classList.toggle("show");
   });
});


</script>
</body>
</html>
