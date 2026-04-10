<?php
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

$id = isset($_GET['id']) ? $_GET['id'] : die('Student ID required');

try {
    $query = "DELETE FROM students WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->execute([':id' => $id]);
    header('Location: index.php?msg=Student deleted successfully');
} catch(PDOException $e) {
    header('Location: index.php?error=Unable to delete student');
}
exit();
?>