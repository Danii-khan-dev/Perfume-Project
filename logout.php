<?php
	session_start();        // Session start

	session_unset();        // Session variables clear
	session_destroy();      // Session destroy

	header("Location: home.php");  // Redirect to login page
	exit();
?>