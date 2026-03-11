<link rel="stylesheet" href="./lib/bootstrap-5.3.3-dist/css/bootstrap.min.css" />

<?php
	include("./inc/database.php");
	
	if(isset($_GET['order_id'])){
		$order_id = $_GET['order_id'];
		
		$orders_id_sql = "SELECT * FROM orders WHERE order_number = '$order_id'";
		
		$order_id_query = mysqli_query($conn, $orders_id_sql);
		
		
		echo "<table class='container table table-hover table-stripid table-bordered'>
				<tr>
					<th>order no</th>
					<th>name</th>
					<th>product_id</th>
					<th>user_id</th>
					<th>quantity</th>
					<th>price</th>
				</tr>";
		
		while($items = mysqli_fetch_assoc($order_id_query)){
		

			echo "<tr>
					<td>$items[order_number]</td>
					<td>$items[name] </td>
					<td>$items[product_id]</td>
					<td>$items[user_id]</td>
					<td>$items[quantity]</td>
					<td>$items[price]</td>
					
			
				</tr>";
				
		}
		
		echo "</table>";
		
	}

?>