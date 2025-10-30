<?php
include "../safe/db.php";
//print_r($_POST);
if(isset($_POST['sql'])){
	$sql = $_POST['sql'];
	db_open();
	$result = $conn->query($sql);
	$kwh = 0;
	if ($result->num_rows > 0) {
		while($row = $result->fetch_assoc()) {
			foreach ($row as $key => $val){
				$kwh += intval($val) / 6000; // W/1000/6 
			}
		}
		echo $kwh;
	} else {
		echo $kwh;
	}
	db_close();
}
?>