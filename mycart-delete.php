<?php
	session_start();
	
	include("./inc/database.php");
	include("./inc/function.php");
	
	
	if(isset($_GET['mycart_id']))
	{
		$cart_id = $_GET['mycart_id'];
		
		$sql_delete = "DELETE FROM cart WHERE id='$cart_id'";
		$sql_query = mysqli_query($conn,$sql_delete);
		
		if($sql_query){
			REDIRECT("mycart.php","Cart Deleted SuccessFully","success");

		}else{
			
			REDIRECT("mycart.php","Cart Not Deleted ","error");
			
		}
	}
?>