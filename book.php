<?php
require_once '../db.php';
header('Content-Type: application/json');

$db = getDb();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        $stmt = $db->query("SELECT * FROM books");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;
    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        $stmt = $db->prepare("INSERT INTO books (title, author, isbn, available) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $input['title'],
            $input['author'],
            $input['isbn'],
            $input['available'] ?? 1
        ]);
        echo json_encode(['success' => true]);
        break;
    // Add PUT and DELETE for edit/delete
}
?>