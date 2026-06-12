<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

$db = new SQLite3('alertas.db');
$db->exec("CREATE TABLE IF NOT EXISTS alertas (id INTEGER PRIMARY KEY, msg TEXT, data DATETIME DEFAULT CURRENT_TIMESTAMP)");

if ($_POST['msg']) {
    $stmt = $db->prepare("INSERT INTO alertas (msg) VALUES (:msg)");
    $stmt->bindValue(':msg', $_POST['msg']);
    $stmt->execute();
    echo json_encode(['ok' => true]);
} else {
    $res = $db->query("SELECT * FROM alertas ORDER BY id DESC LIMIT 10");
    $dados = [];
    while ($row = $res->fetchArray(SQLITE3_ASSOC)) $dados[] = $row;
    echo json_encode($dados);
}
?>