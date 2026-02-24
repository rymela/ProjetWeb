<?php
include_once __DIR__ . '/../../Controller/BookController.php';
include_once __DIR__ . '/../../Model/Book.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Create a new Book object
    $book = new Book(
        $_POST['title'],
        $_POST['author'],
        $_POST['publicationDate'],
        $_POST['language'],
        $_POST['status'],
        $_POST['copies'],
        $_POST['category']
    );
    
    // Save book to database
    $bookController = new bookController();
    $bookController->addBook($book);
    
    // Redirect to book list
    header('Location: showBook.php');
    exit();
}
?>
