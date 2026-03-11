<?php
	function REDIRECT($url,  $message, $type){
		
		$_SESSION['message'] = $message;
		$_SESSION['type'] = $type;
		
		header("location:$url");
		
	}
	
	
	
	function checkuser(){
		
		if(!$_SESSION['user_id'] || !$_COOKIE['user_id']){
			header("location:login.php?msg=Invalid Access Login Now");
		}
		
	}
	
	function get_category_total($id){
		
		global $conn;
		
		$total_sql = "SELECT count(*) as total from products 
						WHERE 
						category_id=$id";
					echo $id;
						
		die();
		
		
		$total_query = mysqli_query($conn, $total_sql);
		$fetch =  mysqli_fetch_assoc($total_query);
		
		return $fetch;
		
		
		
	}
	
	function show_msg(){
		
		if(isset($_SESSION['message']))
		{
		
		echo "<div class='$_SESSION[type]'>
				
				$_SESSION[message]
			
			</div>";
		
		unset($_SESSION['message']);
		unset($_SESSION['type']);
		}
	}
	
	
	
	function get_cart_total()
	{
		global $conn;
		
	
		$total_sql = "SELECT 
						sum( cart.price * cart.quantity) as totalamount , 
						sum( cart.quantity) as totalitems FROM cart 
						
						WHERE 
						user_id = '$_SESSION[user_id]'";
						
		$total_query = mysqli_query($conn, $total_sql);
		
		$total_row = mysqli_fetch_assoc($total_query);
		
		return $total_row;
		
		
	}
	
	function generate_orderno()
	{
		global $conn;
		
		$orderno_sql = "SELECT MAX(order_number) as orderno from orders";
		
		$orderno_query = mysqli_query($conn, $orderno_sql);
		
		$orderno = mysqli_fetch_assoc($orderno_query);
		
		return $new_order_number = ++ $orderno['orderno'];
			
	

	}
	
	
	
	function getAllOrders(){
	
		global $conn;
		
		$sql_for_orders = "SELECT *, 
				sum(quantity) as totalquantity,
				sum(price * quantity) as totalamount
				FROM orders 
				WHERE
				user_id = '$_SESSION[user_id]'
				GROUP BY
				order_number 
				";

		$sql_for_orders_query = mysqli_query($conn,$sql_for_orders);
		
		$order_list = '';
		
		$grand_total_amount = 0;
		
		$grand_total_products = 0;
		
		while($order = mysqli_fetch_assoc($sql_for_orders_query)){
		
			$grand_total_amount += $order['totalamount'];
			$grand_total_products += $order['totalquantity'];
		
		
			if($order['product_status'] == '0'){
				$status = "<a href='#' class='btn btn-sm btn-warning '> Pending </a>";
			} else if($order['product_status'] == '1') {
			
				$status = "<a href='#' class='btn btn-sm btn-primary'> Proccessing </a>";
				
			} else if($order['product_status'] == '2'){
			
				$status = "<a href='#' class='btn btn-sm btn-success '> Completed </a>";
			
			} else{
		  	
				$status = "<a href='#' class='btn btn-sm btn-danger '> Cancelled </a>";
			}
		
			$order_list .=  "<tr>
			
					<td> $order[order_number] </td>
					<td> $order[totalamount] </td>
					<td> $order[totalquantity] </td>
					<td> <a href='order-list.php?order_id=$order[order_number]' class='btn btn-sm btn-info' > View </a> </td>
					<td> $status </td>
				</tr>";
		}
		
		
		$order_list .=  "<tr> <td colspan='5' align='center' height='60'> 
		
							Total amount spend till date = " . number_format($grand_total_amount) . " 
							
							<br /> <br />
							
							Total Products purchased till date = $grand_total_products
							
		
		
						</td></tr>";
		
		return $order_list;
	}
	
	
	
	
?>