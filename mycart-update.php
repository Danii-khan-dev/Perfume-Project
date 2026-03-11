

<?php 
	session_start();
	
	include("./inc/database.php");
	
	if(!isset($_POST['qty'])){
		
		echo "Invalid Access";
	}
	
	// $product_id = $_POST['product_id'][1];
	// $qty = $_POST['qty'][1];
	
	// echo "$product_id = $qty";


	$cart_products = array_combine($_POST['product_id'], $_POST['qty']);
	
	var_dump($cart_products);
	
	foreach($cart_products as $id => $qty)
	{
		$cart_sql = "UPDATE cart SET quantity = '$qty' WHERE product_id='$id'";
	
		$cart_sql_query = mysqli_query($conn,$cart_sql);
		
		if($cart_sql_query){
			
			header("location:mycart.php?success=Cart Successfully Updated");
		}else{
			
			
			header("location:mycart.php?error=Server Is Down");
			
		}
	
		
	}
?>