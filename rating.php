<?php
session_start();
include('./inc/database.php');

if(!isset($_SESSION['user_id'])){
    die("Please login to rate.");
}

$user_id = $_SESSION['user_id'];
$product_id = $_POST['product_id'];
$rating = $_POST['rating'];

$sql = "SELECT * FROM rating WHERE user_id = '$user_id' AND product_id = '$product_id'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {

    echo "Rating already Done";

} else {

	 $sql = "INSERT INTO rating SET user_id = '$user_id', product_id='$product_id',rating = '$rating'";

	$rating_query = mysqli_query($conn, $sql);

	if($rating_query > 0){
		echo "Rating submitted!";
	} else {
		echo "Error!";
	}
}
?>
<br>
<a href="detail.php?id=<?= $product_id ?>">Back to Product</a>