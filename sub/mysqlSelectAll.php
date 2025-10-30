<?php
include "../safe/db.php";
//print_r($_POST);
if(isset($_POST['sql'])){
	$sql = $_POST['sql'];
	db_open();
	$result = $conn->query($sql);

	if ($result->num_rows > 0) {
		while($row = $result->fetch_assoc()) {

			foreach ($row as $key => $val){
				$kwh += $val / 6000; // W/1000/6 
			}

		}
	} else {
		echo 0;
	}
	db_close();
}
?>