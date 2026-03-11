<?php
	include("inc/database.php");
	
	if(!isset($_GET['id'])){
		die('invalid access');
	}
	$id = $_GET['id'];
	
	$delete_sql = "DELETE from products WHERE id = '$id'";
	
	$delete_query = mysqli_query($conn, $delete_sql);
	
	if(!$delete_query){
		echo "product not deleted";
		exit;
	}else{
		header("location:product.php?id=$_GET[category_id]");
		exit;
	}

?>