<?php
	$conn = mysqli_connect('localhost', 'tashanw2_Rivestro', 'tashanw2_Rivestro', 'tashanw2_Rivestro');
	
	if (!$conn) {
		echo "Error: " . mysqli_connect_error();
		exit();
	}
	
	date_default_timezone_set("Asia/Kolkata"); 
?>