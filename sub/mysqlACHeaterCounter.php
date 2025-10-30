<?php
//SELECT COUNT(*) FROM `status` WHERE `datetime` > '2023-11-07 00:00:00' AND `datetime` < '2023-11-07 23:59:59' AND `AC_remote` = 1;
include "../safe/db.php";
//print_r($_POST);
if(isset($_POST['sql'])){
	$sql = $_POST['sql'];
	db_open();
	$result = $conn->query($sql);
	if ($result->num_rows > 0) {
		while($row = $result->fetch_assoc()) {
			echo $row['COUNT(*)'];
		}
	}
	db_close();
}
?>