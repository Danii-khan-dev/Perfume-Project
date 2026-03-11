<?php
	session_start();
	
	include('inc/database.php');
	
	if(!isset($_POST['email'])){
		echo "invalid Access";
	}
	
	$email = $_POST['email'];
	
	$password = $_POST['password'];

	$login_sql = "SELECT * FROM users Where email = '$email' AND password = '$password'";
	
	$login_query = mysqli_query($conn, $login_sql);
	
	$row = mysqli_fetch_assoc($login_query);
	
	$count = mysqli_num_rows($login_query);
	
	if($count > 0){
		$_SESSION['user_id'] = $row['id'];
		
		header('location:home.php');
	}else{
		header('location:login.php');
	}
?>