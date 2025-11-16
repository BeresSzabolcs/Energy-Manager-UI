<?php
header('Content-Type: text/html; charset=utf-8');
date_default_timezone_set("Europe/Budapest");
/*
if ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $_SERVER['SERVER_PORT'] == 443 || $_SERVER['HTTP_HOST'] == 'localhost') {
	
}else{
	header('Location: https://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']);
}
*/

//if($_SERVER['HTTP_HOST']=="localhost"){
	$databaseName = "energy-manager";
	$sqlusername ="energymanager";
	$sqlpassword = "821012";
	/*
	$mailHost = 'mail.pr.hu';
	$SMTP_User = 'sarkanym@pr.hu';
	$SMTP_Passw = 'HSL008cgc145';
	$fromEmail = 'sarkanym@pr.hu';
	$fromName = 'Kindi';
	$email_reply_address = 'beres.szabolcs@gmail.com';
	$email_reply_address_name = 'Béres Szabolcs';
	$bcc_email = 'beres.szabolcs@gmail.com';
	$bcc_email_name = 'Béres Szabolcs';
	*/
	
//}
/*
else if($_SERVER['HTTP_HOST']=="kindi.ddns.net" || $_SERVER['HTTP_HOST']=="kindi.synology.me" || $_SERVER['HTTP_HOST']=="kindi.ddns.net:5901"){
	$databaseName = "energy-manager";
	$sqlusername ="root";
	$sqlpassword = "";
	
	$mailHost = 'mail.pr.hu';
	$SMTP_User = 'sarkanym@pr.hu';
	$SMTP_Passw = 'HSL008cgc145';
	$fromEmail = 'sarkanym@pr.hu';
	$fromName = 'Kindi';
	$email_reply_address = 'beres.szabolcs@gmail.com';
	$email_reply_address_name = 'Béres Szabolcs';
	$bcc_email = 'beres.szabolcs@gmail.com';
	$bcc_email_name = 'Béres Szabolcs';
}*/


// MySQL
$servername = '127.0.0.1';
$username = $sqlusername;
$password = $sqlpassword;
$dbname = $databaseName;
$conn;

function db_open(){
	global $servername, $username, $password, $dbname, $conn;
	// Create connection
	mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
	$conn = new mysqli($servername, $username, $password, $dbname);
	if ($conn->connect_error) {
	  die("Connection failed: " . $conn->connect_error);
	}
}

function db_close(){
	global $servername, $username, $password, $dbname, $conn;
	// Create connection
	$conn->close();
}

// Check connection

if (isset($conn) && $conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 

// Jelenlegi dátum és idő
$date = date('Y-m-d');
$timeHour = date('G');
$time = date('G:i:s');
$timestamp = strtotime("now");

$dateTime = new DateTime();
$dateTime->setTimezone(new DateTimeZone('Europe/Budapest'));

$dateYear = date('Y');



function if_array_exists($array,$value) {
    if(is_array($array) && (isset($array[$value]) || array_key_exists($value,$array))) {
        $result=array();
        $result[0]=$value;
        return $result;
     } else {
        return '<!--- no array named as '.$value.' value in ---!>';
    }
}
?>