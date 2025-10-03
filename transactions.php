<?php
require_once '../db.php';
header('Content-Type: application/json');

$db = getDb();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        $stmt = $db->query("SELECT t.*, b.title, u.username FROM transactions t JOIN books b ON t.book_id = b.id JOIN users u ON t.user_id = u.id");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;
    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);
        // Borrow book
        $stmt = $db->prepare("INSERT INTO transactions (user_id, book_id, borrow_date) VALUES (?, ?, NOW())");
        $stmt->execute([
            $input['user_id'],
            $input['book_id']
        ]);
        // Decrease available count
        $db->prepare("UPDATE books SET available = available - 1 WHERE id = ?")->execute([$input['book_id']]);
        echo json_encode(['success' => true]);
        break;
    // Add logic for returning books (update returned, increase available)
    case 'PUT':
        $input = json_decode(file_get_contents('php://input'), true);
        // Return book
        $stmt = $db->prepare("UPDATE transactions SET returned = 1, return_date = NOW() WHERE id = ?");
        $stmt->execute([$input['transaction_id']]);
        $db->prepare("UPDATE books SET available = available + 1 WHERE id = ?")->execute([$input['book_id']]);
        echo json_encode(['success' => true]);
        break;
}
?>