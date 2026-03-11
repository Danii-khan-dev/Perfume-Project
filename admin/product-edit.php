<?php
	include("inc/sidebarr.php");
	
	if(!isset($_GET['id'])){
		die('invalid access');
	}
	
	$id = $_GET['id'];
	
	$product_sql = "SELECT * FROM products WHERE id = '$id'";
	
	$product_query = mysqli_query($conn, $product_sql);
	
	$product = mysqli_fetch_assoc($product_query);

	//--GET category 
	
	$category_sql = "SELECT * from categories ORDER BY id DESC";
	
	$category_query = mysqli_query($conn, $category_sql);
	
	$categories = '';
	
	while($category = mysqli_fetch_assoc($category_query)){
		if($product['category_id'] == $category['id']){
			
			$selected = 'selected';
		}else{
			$selected = '';
		}
		
		$categories .= "<option value='$category[id]' $selected> $category[name]</option>";
	}
?>

<html>
	<head>
			<link rel="stylesheet" href="./lib/bootstrap-5.3.3-dist/css/bootstrap.min.css" />
	</head>
	<body>
	

		
		

		
			< Go Back
			
		</a>
		
				<div class='float-end w-75'>
				<a href='product.php?category_id=$category[id]' class='btn btn-secondary btn-sm'>Go back</a>
					<form action='product-edit-process.php' method='post'>
						<input type='hidden' name='id' value="<?php echo $id ?>" />
						
						<input type='text' name='name' placeholder='product' class='form-control mb-3 mt-3' value='<?php echo $product["name"]  ?>' />
						
						<textarea name='description' class='form-control mb-3' value='<?php echo $product["description"]  ?>'>  </textarea>
						
						<input type='file' name='image' class='form-control mb-3'  />
						
						<input type='number' name='price' placeholder='price...' class='form-control mb-3' value='<?php echo $product["new_price"] ?>' />
						
						<select name='status' class='form-control mb-3'>
							<option value='1' <?php if($product['status'] == 1) echo "selected"?> >
								Enable
							</option>
							
							<option value='1' <?php if($product['status'] == 0) echo "selected"?> >
								Disable
							</option>
						</select>
						
						<select name='category' class='form-control'>
							
							
							
									<?php echo $categories ?>
					
						<select>
							
							<input type='submit' value='update' class='btn btn-success'/>
						
					
					
					</form>
				</div>
		
	
		</body>
</html>
