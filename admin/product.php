<?php
	
	include('./inc/sidebarr.php');
	
	if(!isset($_GET['category_id'])){
		echo "Invalid Access";
	}
	
	$category_id = $_GET['category_id'];
	
	$category_sql = "SELECT * FROM products where category_id = '$category_id'";
	
	$category_query = mysqli_query($conn, $category_sql);
	
	$categories = '';
	
	while($category_items = mysqli_fetch_assoc($category_query)){
		$categories .= "<tr>
						<td><img src='images/$category_items[image]' width='200' /></td>
						<td>$category_items[name]</td>
						<td>$category_items[quantity]</td>
						<td>$category_items[new_price]</td>
						<td>
							<a href='product-edit.php?id=$category_items[id]' class='btn btn-info'>Edit</a>|
							<a href='product-delect.php?id=$category_items[id]' class='btn btn-danger'>Delect</a>
						</td>
						</tr>";
	}
	


?>
<link rel='stylesheet' href='lib/bootstrap-5.3.3-dist/css/bootstrap.min.css'/>
<link rel='stylehsheet' href='styles/category.css' />
<div class='float-end w-75'>
	<a href='./product-create.php' class='btn btn-success mb-4'>Create New</a>

	<table class='table table-stripped table-hover '>
		<tr>
			<th>Image</th>
			<th>Name</th>
			<th>Quantity</th>
			<th>Price</th>
			<th>Modify</th>
			
		</tr>
		
		<tr>
			<?php echo $categories;  ?>
		
		</tr>

	</table>
</div>