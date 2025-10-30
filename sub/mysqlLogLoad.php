<?php
// mysqlLogLoad.php
include "../safe/db.php";

header('Content-Type: application/json'); // Fontos: JSON választ küldünk

$response = []; // Ez lesz a JSON válaszunk

if(isset($_POST['sql_mode']) && isset($_POST['targetDay'])){
    $mode = $_POST['sql_mode'];
    $targetDay = $_POST['targetDay'];
    $limit = isset($_POST['limit']) ? intval($_POST['limit']) : 200; // Alapértelmezett limit
    $offset = isset($_POST['offset']) ? intval($_POST['offset']) : 0; // Alapértelmezett offset
    $sinceId = isset($_POST['sinceId']) ? intval($_POST['sinceId']) : 0; // Új paraméter az új logokhoz

    db_open();
    $conn = $GLOBALS['conn']; // Hozzáférés a globális $conn változóhoz a db.php-ból

    $sql = "";

    if ($mode == 'initial_load' || $mode == 'load_more') {
        // Kezdeti betöltés vagy "Tölts be többet" mód: legfrissebbek elöl, limit és offset
        $sql = "SELECT `id`, `datetime`, `log` FROM `logs` WHERE `datetime` >= '" . $targetDay . " 00:00:00' AND `datetime` <= '" . $targetDay . " 23:59:59' ORDER BY `id` DESC LIMIT " . $limit . " OFFSET " . $offset;
    } elseif ($mode == 'update') {
        // Frissítés mód: csak az új logokat kéri le egy adott ID óta, növekvő ID szerint
        $sql = "SELECT `id`, `datetime`, `log` FROM `logs` WHERE `datetime` >= '" . $targetDay . " 00:00:00' AND `datetime` <= '" . $targetDay . " 23:59:59' AND `id` > " . $sinceId . " ORDER BY `id` ASC";
    } else {
        $response['error'] = "Érvénytelen SQL mód.";
        echo json_encode($response);
        db_close();
        exit();
    }

    $result = $conn->query($sql);

    if ($result) {
        if ($result->num_rows > 0) {
            $logs = [];
            while($row = $result->fetch_assoc()) {
                $logs[] = $row; // Hozzáadjuk a sort a logok tömbhöz
            }
            $response['success'] = true;
            $response['logs'] = $logs;
        } else {
            $response['success'] = true;
            $response['logs'] = []; // Üres tömb, ha nincs találat
            $response['message'] = "Nincsenek log bejegyzések, vagy elfogytak a régebbi logok.";
        }
    } else {
        $response['error'] = "Adatbázis lekérdezési hiba: " . $conn->error;
    }
    db_close();
} else {
    $response['error'] = "Hiányzó paraméterek.";
}

echo json_encode($response); // JSON válasz küldése
?>