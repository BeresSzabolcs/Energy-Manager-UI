<?php
// Hibaüzenetek bekapcsolása a hibakeresés idejére
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');

// Ellenőrizzük, hogy a db.php létezik-e az megadott relatív útvonalon
$db_path = "../safe/db.php";
if (!file_exists($db_path)) {
    // Ha a /sub/ mappában van a script, lehet, hogy a db.php relatív útvonalát módosítani kell
    echo json_encode(array("error" => "db.php nem található itt: " . realpath("..") . "/safe/db.php"));
    exit;
}

include $db_path;

if (isset($_POST['sql'])) {
    $sql = $_POST['sql'];
    
    // Adatbázis megnyitása
    if (function_exists('db_open')) {
        db_open();
    }
    
    global $conn;
    if (!$conn) {
        echo json_encode(array("error" => "Adatbázis csatlakozási hiba!"));
        exit;
    }

    $result = $conn->query($sql);
    if (!$result) {
        echo json_encode(array("error" => "SQL hiba: " . $conn->error));
        exit;
    }

    $data = array();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            if (isset($row['id'])) {
                unset($row['id']);
            }
            
            foreach ($row as $key => $val) {
                if (is_numeric($val)) {
                    $row[$key] = $val + 0;
                }
            }
            
            $data[] = $row;
        }
    }

    if (function_exists('db_close')) {
        db_close();
    }

    echo json_encode($data);
} else {
    echo json_encode(array("error" => "Nincs SQL paraméter megadva"));
}
?>