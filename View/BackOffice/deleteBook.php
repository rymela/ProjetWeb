<?php
include_once __DIR__ . '/../../Controller/BookController.php';

// Get book id from URL
$id = $_GET['id'] ?? null;

if ($id) {
    // Delete the book
    $bookController = new bookController();
    $bookController->deleteBook($id);
}

// Redirect back to book list
header('Location: showBook.php');
exit();
?>
