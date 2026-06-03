<?php
header("Acces-Control-Allow-Origin: *");
header("Acces-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET'){
    $stmt = $pdo->query("SELECT * FROM habits");
    echo json_encode($stmt->fetchAll());
    exit;
}
if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    if (!empty($input)) {
        $sql = "INSERT INTO habits (id, title, completed, date) VALUES (:id, :title, :completed, :date)
                ON DUPLICATE KEY UPDATE title = VALUES(title), completed = VALUES(completed)";
        
        $stmt = $pdo->prepare($sql);

        foreach ($input as $habit) {
            $stmt->execute([
                ':id' => $habit['id'],
                ':title' => $habit['title'],
                ':completed' => $habit['completed'] ? 1 : 0,
                ':date' => $habit['date']
            ]);
        }
        echo json_encode(["status" => "success"]);
    }
    exit;
}
?>