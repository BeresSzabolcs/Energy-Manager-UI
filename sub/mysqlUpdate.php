<?php
include "../safe/db.php";
//print_r($_POST);
if(isset($_POST['sql'])){
	$sql = $_POST['sql'];
	db_open();
	//echo $sql;
	if (mysqli_query($conn, $sql)) {
	  echo "ok";
	} else {
	  echo "Error updating record: " . mysqli_error($conn);
	}
	db_close();
}
?>