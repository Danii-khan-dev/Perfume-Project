<link rel="stylesheet" href="lib/bootstrap-5.3.3-dist/css/bootstrap.min.css" />

<h1 align='center'>Shoping Cart</h1>

<?php 
	session_start();
	
	include("./inc/database.php");
	
	$user_id = $_SESSION['user_id'];
	
	
	
	if(isset($_GET['error'])){
		
		echo $_GET['error'];
		
	}else if(isset($_GET['success'])){
		
		echo $_GET['success'];
	
	}

	
	$mycart_sql = "SELECT products.name,
					products.quantity,
					products.image,
					products.category_id,
					cart.id,
					cart.quantity,
					cart.user_id,
					cart.product_id,
					cart.price,
					(cart.price * cart.quantity) as amount
					FROM
					cart INNER JOIN	products
					ON
					cart.product_id = products.id
					WHERE
					user_id = '$user_id'";
					
	
	$mycart_query = mysqli_query($conn, $mycart_sql);
	
	
			
	
	
	echo "<form action='mycart-update.php' method='post'>";
	echo "<table class='table table-striped table-hover table-warning w-75' align='center'>
	
		<tr>
			<th>image</th>
			<th>product_name</th>
			<th>quantity</th>
			<th>price</th>
			<th>amount</th>
			<th>Delete</th>
			
			
		 </tr>";
		 
		 $totalamount = 0;
	
	
	while($row = mysqli_fetch_assoc($mycart_query))
	{
		
		
		
		echo "<tr>
				<td><img src='images/$row[image]' width='150'/></td>
				<td>$row[name]</td>
				<td> 
					<input type='number' min='1' max='9' value='$row[quantity]' name='qty[]' />
					<input type='hidden' value='$row[product_id]' name='product_id[]' />
				</td>
				<td>$row[price]</td>
				<td> $row[amount] </td>
				<td><a href='mycart-delete.php?mycart_id=$row[id]' class='btn btn-danger'>Remove</a></td>
			
		
			</tr>";
			
			$totalamount += $row['amount'];
	}
	
	
	
	echo "
			<tr>
				<td colspan='4'> Total </td>
				<td> " . $totalamount  ." </td>
			</tr>
			
			<tr>
				<td colspan='5' align='center' height='60'>  
					<input type='submit' class='btn btn-info' value='Update Cart' /> 
					|
					<a href='product.php' class='btn btn-primary'>Continue Shopping</a>
					|
					<a href='checkout.php' class='btn btn-dark'>Checkout</a>
				</td>
			
			</tr>
		</table>
		
		</form>
		";
?>