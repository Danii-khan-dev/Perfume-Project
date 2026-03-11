<?php
	include("inc/database.php");
	
	if(!isset($_POST['name'])){
		header("location:product-create.php");
	}
	
	
		$name = $_POST['name'];
		$description = $_POST['description'];
		$new_price = $_POST['price'];
		$status = $_POST['status'];
		$category_id = $_POST['category'];
		
		$filename = $_FILES['image']['name'];
		$tmpname = $_FILES['image']['tmp_name'];
		
		$dir = "./images/";
		
	$done = move_uploaded_file($tmpname,$dir . $filename);
	
	if(!$done)
	{
		die("File Not Uploaded");
	}
	
	$create_sql = "INSERT INTO `products`
	( name, description ,new_price, category_id, image,status)
	VALUES 
	('$name', '$description', '$new_price', '$category_id', '$filename','$status')";
	
	$create_query = mysqli_query($conn, $create_sql);
	
	$create_total = mysqli_affected_rows($conn);
	
	if($create_total == 1){
		header("location:product.php?category_id=$category_id");
	}else{
		header('location:product-create.php');
	}


?>