<?php
include "../safe/db.php";
//print_r($_POST);
if(isset($_POST['sql'])){
	$sql = $_POST['sql'];
	db_open();
	$result = $conn->query($sql);

	if ($result->num_rows > 0) {
		while($row = $result->fetch_assoc()) {
			echo("{");
			$n = 0;
			foreach ($row as $key => $val){
				if($key != "id"){
					if($n == 0){
						$n++;
					}else{
						echo(", ");
					}
					if($key == "datetime" || $key == "log"){
						echo('"'.$key.'": "'.$val.'"');
					}else{
						echo('"'.$key.'": '.$val);
					}
				}
			}
			echo('}');
		}
	} else {
	  //echo "$sql";
	}
	db_close();
}
?>