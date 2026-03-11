<?php
	session_start();
	
	require("./inc/database.php");
	
	require("./inc/function.php");
	
	
	$user_id = $_SESSION['user_id']; 
	
	$order_number = generate_orderno();
	
	
	$order_num_sql = "SELECT * FROM cart WHERE user_id = '$user_id'";
						
	$order_num_query = mysqli_query($conn, $order_num_sql);
	
	while($orders = mysqli_fetch_assoc($order_num_query))
	{
		
		
		$sql_add_to_order = "INSERT INTO orders SET order_number = '$order_number' , product_id='$orders[product_id]' , user_id = '$user_id' , name = '$orders[name]' , price = '$orders[price]' , quantity = '$orders[quantity]' ";
		
		
		$query = mysqli_query($conn,$sql_add_to_order);
		
		
		if($query){
			
			$all_delete_sql = "DELETE FROM cart WHERE id = '$orders[id]'";
			
			$all_delete_query = mysqli_query($conn, $all_delete_sql);
			
			if($all_delete_query)
			{
				echo "Done" ;
			}
			
			
			
		}
		
		
	}
		

		

// select * from cart where user_id = $user_id

// $orderno = generate_orderno();

// while($cart_item = '') {
	

// insert into orders set orderno = '$orderno', product_name='cart_product_name', product_price = 'cart_product_price'


// delete from cart where id =  'cart_id'


// }

?>



