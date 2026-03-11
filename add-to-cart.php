<?php
	
	session_start();
	
	include('./inc/database.php');
	
	if(!isset($_SESSION['user_id'])){
		header("location: login.php?msg=Invalid user plz login first");
		exit();
	}


	

	
	
	$user_id = $_SESSION['user_id'];
	
	$product_id = $_GET['product_id'];
	
	$name = $_GET['product_name'];
	
	$quantity = $_GET['quantity'];
	
	$price = $_GET['price'];

	$sql = "INSERT into cart SET user_id = '$user_id', name='$name', 
	product_id='$product_id', quantity = '$quantity', price='$price'";
	
	$query = mysqli_query($conn, $sql);
	
	if(mysqli_affected_rows($conn) > 0)
	{
		header('location:mycart.php');
		
	}
		
		

?>