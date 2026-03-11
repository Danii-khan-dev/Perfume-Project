<?php 
	session_start();
	include('./inc/database.php');

	$category_sql = "SELECT * FROM categories";
	$category_query = mysqli_query($conn, $category_sql);

	$categories = '';
	while($category_items = mysqli_fetch_assoc($category_query)){
		$categories .= "<a href='category.php?category_id=$category_items[id]'>$category_items[name]</a>";
	}
?>
<link rel='stylesheet' href='./styles/menu.css' />
<div class="header-wrapper">
    <div class='main'>
        <div class='left-section'>
            <a href='home.php'><h1>Fragrance</h1></a>
        </div>
        <div class='center'>
            <?php echo $categories; ?>
        </div>
        <div class='right-section'>
            <form action='search.php' method='post'>
                <input type='text' placeholder='Search products...' name='search'/>
                <input type='submit' value='Search' />
            </form>
            
            <?php
			 
			 $user_sql = "SELECT * from users";
			 
			 $user_query = mysqli_query($conn, $user_sql);
			 
			 $users = mysqli_fetch_assoc($user_query);
			
            if(isset($_SESSION['user_id'])){
                $user_email = $_SESSION['user_id'];
                $user_initial = strtoupper(substr($user_email, 0, 1));
                
                echo "<div class='user-profile'>
                        <div class='user-icon'>$user_initial</div>
                        <div class='dropdown-menu'>
                            <div class='user-info'>
                                <div class='user-name'>Welcome, " . htmlspecialchars($users['fullname']) . "</div>
                            </div>
                            <div class='menu-items'>
                                <a href='profile.php' class='menu-item'>My Profile</a>
                                <a href='../order.php' class='menu-item'>My Orders</a>
                                <a href='wishlist.php' class='menu-item'>Wishlist</a>
                            </div>
                            <div class='logout-btn'>
                                <a href='../logout.php' class='menu-item'>Logout</a>
                            </div>
                        </div>
                      </div>";
            } else {
                echo "<a href='login.php' class='login-button'>Login/Register</a>";
            }
            ?>
        </div>
    </div>
</div>

<script src='./script/menu.js'></script>
