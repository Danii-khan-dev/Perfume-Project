<?php
	session_start();
?>


<link rel='stylesheet' href='./styles/register.css' />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />

 <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet" />
<div class="register-container">
	<form action='register-process.php' method='post'>
        <h2>Sign Up</h2>
        <div class="input-box">
            <i class="fa fa-user"></i>
            <input type="text" placeholder="Fullname" name='fullname'>
        </div>
        <div class="input-box">
            <i class="fa fa-user"></i>
            <input type="text" placeholder="Username" name='username'>
        </div>
        <div class="input-box">
            <i class="fa fa-envelope"></i>
            <input type="text" placeholder="Email" name='email'>
        </div>
        <div class="input-box password-container">
            <i class="fa fa-lock"></i>
            <input type="password" name="password" placeholder="Enter your Password">
            <!-- <i class="fa fa-eye eye" id="togglePassword"></i> -->
        </div>
        <div class="remember-forgot">
            <label><input type="checkbox"> Remember me</label>
            
        </div>
        <button class="login-btn">Login</button>
        <div class="signup-text">
            Do You have an account? <a href="login.php" id="signIn">Sign In</a>
        </div>
        <div class="social-login">
            <span>or connect with</span>
            <a href="#"><i class="fa fa-facebook"></i></a>
            <a href="#"><i class="fa fa-google"></i></a>
            <a href="#"><i class="fa fa-github"></i></a>
        </div>
	</form>
</div>
