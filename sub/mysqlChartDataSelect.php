<?php
include "../safe/db.php";
//print_r($_POST);
if(isset($_POST['sql'])){
	$sql = $_POST['sql'];
	db_open();
	$result = $conn->query($sql);
	$a = 0;
	$n = 0;
	if ($result->num_rows > 0) {
		while($row = $result->fetch_assoc()) {
			if($a == 0){
				echo '{"'.$a.'": ';
			}else{
				echo ', "'.$a.'": ';
			}
			foreach ($row as $key => $val){
				if($n == 0) echo("{");
				if($key != "id"){
					if($n == 0){
						$n++;
					}else{
						echo(", ");
					}
					if($key == "datetime"){
						echo('"'.$key.'": "'.$val.'"');
					}else{
						echo('"'.$key.'": '.$val);
					}
				}
				
			}
			echo('}');
			$n = 0;
			$a++;
		}
		echo('}');
	} else {
	  //echo "$sql";
	}
	db_close();
}
?>