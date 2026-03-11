<?php 

	include('inc/menu.php');
	
	if(isset($_POST['search'])){
		$search = $_POST['search'];
	}
	
	$search_sql = "SELECT * FROM products WHERE name like '%$search%' order by name ASC";
	
	$search_query = mysqli_query($conn, $search_sql);
	
	$search = '';
	
	while($search_items = mysqli_fetch_assoc($search_query)){
		$search .= "<a href='detail.php?id=$search_items[id]&category_id=$search_items[category_id]'><div class='card5'>
						<div class='pic5'>
							<img src='images/$search_items[image]' />
						</div>
						<div class='text5'>
							<p>$search_items[name]</p>
							<s>$search_items[old_price]</s>Rs. $search_items[new_price]
							<div class='button'>
								<a href='#' class='ancor'>Add to cart</a>
							</div>
						</div>
						
					</div>
					</a>";
	}


?>

<link rel='stylesheet' href='./styles/search.css' />
<div class='card6'>
	<?php echo $search; ?>
</div>

<?php include('inc/footer.php') ?>