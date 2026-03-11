<?php
	session_start();

	require_once('inc/database.php');
	require_once('inc/function.php');

	$total = get_cart_total();

?>

<link rel='stylesheet' href='./lib/bootstrap-5.3.3-dist/css/bootstrap.min.css' />

	<a href='mycart.php' class='btn btn-info m-4' >Check Cart</a>
	
	<div class='container'>
		<h1>Checkout</h1>
		<hr />
		
		<h3>Shopping Cart Total</h3>
		<b class='d-inline'> Total Items: </b>
		<p class='d-inline'><?php echo $total['totalitems'] ?></p>
		
		<br /> 
		
		<b class='d-inline'> Total Amount: </b>
		<p class='d-inline'><?php echo $total['totalamount'] ?></p>
		
		
		<h3 class='mt-3'>Delivery Charges</h3>
		<p> 250/- </p>
		
		<form method='post' action='checkout-process.php'>
			<h3>Shipping Address:</h3>
				<textarea name='shipping_address' class='form-control' rows='5'></textarea>
				
			<b>Phone: </b>
			<input type='text' name='phone' class='form-control' />
			
			
			<h3>Payment Method</h3>
			
				<input type='radio' name='paymentmethod' value='cashondelivery' /> Cash On Delivery
				
				<a href='orders.php' class='btn btn-info'>Check Out</a>
				<hr />
				
			</div>
		</form>
		
	</div>