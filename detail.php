<?php
	
	
	include('./inc/menu.php');
	
	if(isset($_GET['id'])){
		$product_id = $_GET['id'];
		
	}
	
	$product_id = $_GET['id'];

	$sql = "SELECT AVG(rating) AS avg_rating, COUNT(rating) AS total_votes 
			FROM rating
			WHERE product_id = '$product_id'";

	$result = mysqli_query($conn, $sql);
	
	$row = mysqli_fetch_assoc($result);

	$average = round($row['avg_rating'] ?? 0, 1);
	
	$votes = $row['total_votes'];

	echo "<h3>Average Rating: $average ⭐ ($votes Votes)</h3>";
	
	$detail_sql = "SELECT * FROM products WHERE id = '$product_id'";
	
	$detail_query = mysqli_query($conn, $detail_sql);
	
	$all = '';
	
	while($detail = mysqli_fetch_assoc($detail_query)){
		$all .= "<div class='pic'>
					<img src='images/$detail[image]' class='animate__animated animate__bounce'/>
				</div>
				<div class='text4'>
					<h2>$detail[name]</h2>
					<s>Rs.$detail[old_price]</s><span class='price'>Rs.$detail[new_price]</span>
					<p>$detail[description]</p>
					<a href='add-to-cart.php?product_id=$detail[id]&product_name=$detail[name]&price=$detail[new_price]&quantity=$detail[quantity]'>Add to cart</a>
				<form action='rating.php' method='POST'>
						<input type='hidden' name='product_id' value='$detail[id]' />

   

						  <div class='rating'>

							<input type='radio' name='rating' id='star5' value='5'>
							<label for='star5'>★</label>

							<input type='radio' name='rating' id='star4' value='4'>
							<label for='star4'>★</label>

							<input type='radio' name='rating' id='star3' value='3'>
							<label for='star3'>★</label>

							<input type='radio' name='rating' id='star2' value='2'>
							<label for='star2'>★</label>

							<input type='radio' name='rating' id='star1' value='1'>
							<label for='star1'>★</label>

						</div>

						<button type='submit'>Submit Rating</button>
					</form>
				</div>";
	
				
				$related = $detail['category_id'];
	}
	

	
	$sql = "SELECT * from products WHERE category_id = '$related' limit 0,8";
	
	$query = mysqli_query($conn, $sql);
	
	$items = '';
	
	while($related_item = mysqli_fetch_assoc($query)){
		$items .= "<div class='card3'>
						<div class='pic3'>
							<img src='images/$related_item[image]'  />
						</div>
						<div class='text3'>
							<p>$related_item[name]</p>
							<s>$related_item[old_price]</s>Rs. $related_item[new_price]
							<div class='button'>
								<a href='#' class='ancor'>Add to cart</a>
							</div>
						</div>
					
					</div>";
	}
?>
<link rel='stylesheet' href='./styles/detail.css' />

<link rel='stylesheet' href='./styles/related.css' />

<link
    rel='stylesheet'
    href='https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css'
  />
  
    <style>
        .rating {
            direction: rtl;
            unicode-bidi: bidi-override;
            font-size: 45px;
        }

        .rating input {
            display: none;
        }

        .rating label {
            color: #ccc;
            cursor: pointer;
        }

        .rating input:checked ~ label {
            color: gold;
        }

        .rating label:hover,
        .rating label:hover ~ label {
            color: gold;
        }
    </style>
<div class='detail'>
	<?php echo $all ?>

</div>


<div class='text5'>
	<h4>Related Products</h4>
</div>
<div class='related'>
	<?php echo $items;  ?>

</div>


<?php include('inc/footer.php') ?>