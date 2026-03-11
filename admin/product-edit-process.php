<?php 
	require('inc/database.php');
	
	if(!isset($_POST['id']))
		
		{
			die('invalid access');
		}

	$id = $_POST['id'];
	$name = $_POST['name'];
	$description = $_POST['description'];
	$new_price = $_POST['price'];
	$category = $_POST['category'];
	$status = $_POST['status'];
	
	$create_sql = "UPDATE products
					SET
					name = '$name',
					description = '$description',
					new_price = '$new_price',
					category_id = '$category',
					status = '$status'
					WHERE
					id ='$id'";
					;
	$create_query = mysqli_query($conn, $create_sql);
	
	if( mysqli_affected_rows($conn) > 0)
	{
		header("location: product.php?id=$category");
	}else{
		header('location: product-create.php');
	}
					
?>