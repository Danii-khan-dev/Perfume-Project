<link rel="stylesheet" href="./lib/bootstrap-5.3.3-dist/css/bootstrap.min.css" />

<?php
	session_start();
	require("./inc/database.php");
	require("./inc/function.php");
	
	
	$orders = getAllOrders();
	
	


?>

<div class="container">

	<table class="table table-hover table-stripid table-bordered">
		<thead>
			<th>Order Number </th>
			<th>Product Number </th>
			<th>Quantity </th>
			<th>Action</th>
		</thead>
		
		
	<?php echo $orders ?>
		
	</table>
	
</div>