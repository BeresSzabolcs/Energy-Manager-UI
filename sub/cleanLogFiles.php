<?php
include "../safe/db.php";
//print_r($_POST);
if(isset($_POST['sql'])){
	$sql = "DELETE * FROM `logs` WHERE `datetime` < NOW() - INTERVAL 1 MONTH"
	db_open();
	$result = $conn->query($sql);
	db_close();
}
?>