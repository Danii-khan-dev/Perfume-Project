<?php
	include('./inc/database.php');
	
	if(!isset($_POST['fllname'])){
		echo "invalid access";
	}
	
	$fullname = $_POST['fullname'];
	
	$username = $_POST['username'];
	
	$email = $_POST['email'];
	
	$password = $_POST['password'];
	
	$user_sql = "INSERT into users SET fullname = '$fullname', username = '$username', email = '$email', password = '$password'";
	
	$user_query = mysqli_query($conn, $user_sql);
	
	if($user_query == 1){
		header('location:login.php');
		
	}else{
		header('location:register.php');
	}


?>