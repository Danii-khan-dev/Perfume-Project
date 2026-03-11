<?php
	

	include("./inc/menu.php");
	
	$product_sql = "SELECT * FROM products WHERE category_id = 1 LIMIT 0,8";
	
	$products_query = mysqli_query($conn, $product_sql);
	
	$products = '';
	
	while($product_items = mysqli_fetch_assoc($products_query)){
		$products .= "<a href='detail.php?id=$product_items[id]'><div class='card'>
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
	
	
	$pro_sql = "SELECT * FROM products WHERE category_id = 2 LIMIT 0,8";
	
	$pro_query = mysqli_query($conn, $pro_sql);
	
	$pro = '';
	
	while($product_item = mysqli_fetch_assoc($pro_query)){
		$pro .= "<a href='detail.php?id=$product_item[id]'><div class='card'>
						<div class='pic'>
							<img src='images/$product_item[image]' />
						</div>
						<div class='text'>
							<p>$product_item[name]</p>
							<s>$product_item[old_price]</s>Rs. $product_item[new_price]
							<div class='button'>
								<a href='#' class='ancor'>Add to cart</a>
							</div>
						</div>
						
					</div>
					</a>";
		
	}
?>

<link rel='stylesheet' href='lib/bootstrap-5.3.3-dist/css/bootstrap.min.css' />

<div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="./images/01.webp" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="./images/02.webp" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="./images/03.webp" class="d-block w-100" alt="...">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<link rel='stylesheet' href='styles/main.css' />

<div class='products'>

	<?php echo $products  ?>


</div>
<div class='text2'>
	<h2>For Women</h2>
</div>

<div class='products'>

	<?php echo $pro  ?>


</div>

<script src='lib/bootstrap-5.3.3-dist/js/bootstrap.min.js'></script>

<?php include('./inc/footer.php')  ?>