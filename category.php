<?php
	
	
	include("./inc/menu.php");
	if(!isset($_GET['category_id'])){
		echo "invalid access";
	}
	
	$category_id = $_GET['category_id'];
	
	$product_sql = "SELECT * FROM products WHERE category_id = '$category_id'";
	
	$product_query = mysqli_query($conn,$product_sql);
	
	$products='';
	
	
	while($product_items = mysqli_fetch_assoc($product_query)){
		
		$products .= "<a href='detail.php?id=$product_items[id]&category_id=$product_items[category_id]'><div class='card'>
						<div class='pic'>
							<img src='images/$product_items[image]' />
						</div>
						<div class='text'>
							<p>$product_items[name]</p>
							<s>$product_items[old_price]</s>Rs. $product_items[new_price]
							<div class='button'>
								<a href='#' class='ancor'>Add to cart</a>
							</div>
						</div>
						
					</div>
					</a>";
	}

?>
<link rel='stylesheet' href='./styles/category.css' />
<div class='products'>
	<?php echo $products; ?>



</div>

<?php include('inc/footer.php') ?>