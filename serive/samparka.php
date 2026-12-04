<?php
	$conn = mysqli_connect('localhost', 'Your_database', 'Your_database', 'Your_database');
	
	if (!$conn) {
		echo "Error: " . mysqli_connect_error();
		exit();
	}
	
	date_default_timezone_set("Asia/Kolkata"); 
?>