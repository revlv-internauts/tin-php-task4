<?php
require_once 'student_db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['id'], $_POST['first_name'], $_POST['middle_name'], $_POST['last_name'], $_POST['age'])) {
        $stmt = $pdo->prepare("
            UPDATE students
            SET first_name = ?, middle_name = ?, last_name = ?, age = ?
            WHERE id = ?
        ");
        $stmt->execute([
            $_POST['first_name'],
            $_POST['middle_name'],
            $_POST['last_name'],
            (int)$_POST['age'],
            (int)$_POST['id']
        ]);
    }
}
header("Location: index.php");
exit;

?>