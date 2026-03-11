<?php 
	include('./inc/sidebarr.php');
	$create_sql = "SELECT * FROM categories";
	
	$create_query = mysqli_query($conn, $create_sql);
	
	$create = '';
	
	while($create_items = mysqli_fetch_assoc($create_query)){
		$create .= "<option value='$create_items[id]' name='category_id'>
						$create_items[name]
					</option>";
	}

?>


<link rel="stylesheet" href="./lib/bootstrap-5.3.3-dist/css/bootstrap.min.css" />


	<div class='w-75 float-end' >
	<a href='product.php' class='btn btn-danger mb-4'>Go back</a>
				<form action='product-create-process.php' method='post' enctype='multipart/form-data' >
		
					<input type='text' name='name' placeholder='Enter product name' class='form-control mb-3' />
					
					<textarea name='description' class='form-control mb-3'></textarea>
					
					<input type='file' name='image' class='form-control mb-3'/>
					
					<input type='number' name='price' placeholder='price...' class='form-control mb-3'/>
					
					<select name='status' class='form-control mb-3'>
						<option value="1" selected>Enable </option>
						<option value="0">Disable </option>
						
					
					</select>
					<select name='category' class='form-control mb-3'>
						<?php echo $create ?>
					
					</select>
					<input type='submit' class='btn btn-success' value='Add' />
		
		
				</form>
		</div>	
	