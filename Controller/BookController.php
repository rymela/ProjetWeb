<?php
include_once __DIR__ . '/../config.php';
include_once __DIR__ . '/../Model/Book.php';

class bookController {
    
    // Display book details (for debugging)
    public function showBookDetails($book) {
        echo "Title: " . $book->getTittle() . "<br>";
        echo "Author: " . $book->getAuthor() . "<br>";
        echo "Publication Date: " . $book->getPublicationDate() . "<br>";
        echo "Language: " . $book->getLanguage() . "<br>";
        echo "Status: " . $book->getStatus() . "<br>";
        echo "Copies: " . $book->getCopies() . "<br>";
        echo "Category: " . $book->getCategory() . "<br>";
    }

    // List all books from database
    public function listBooks() {
        $sql = "SELECT * FROM book";
        $db = config::getConnexion();
        try {
            $liste = $db->query($sql);
            return $liste;
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }
    
    // Delete a book by id
    public function deleteBook($id) {
        $sql = "DELETE FROM book WHERE id = :id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([':id' => $id]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }
    
    // Add a new book to database
    public function addBook($book) {
        $sql = "INSERT INTO book (title, author, publicationDate, language, status, copies, category) 
                VALUES (:title, :author, :publicationDate, :language, :status, :copies, :category)";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                ':title' => $book->getTittle(),
                ':author' => $book->getAuthor(),
                ':publicationDate' => $book->getPublicationDate(),
                ':language' => $book->getLanguage(),
                ':status' => $book->getStatus(),
                ':copies' => $book->getCopies(),
                ':category' => $book->getCategory()
            ]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }
    
    // Update a book
    public function updateBook($book, $id) {
        $sql = "UPDATE book SET 
                title = :title,
                author = :author,
                publicationDate = :publicationDate,
                language = :language,
                status = :status,
                copies = :copies,
                category = :category
                WHERE id = :id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                ':id' => $id,
                ':title' => $book->getTittle(),
                ':author' => $book->getAuthor(),
                ':publicationDate' => $book->getPublicationDate(),
                ':language' => $book->getLanguage(),
                ':status' => $book->getStatus(),
                ':copies' => $book->getCopies(),
                ':category' => $book->getCategory()
            ]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }
    
    // Get a book by id
    public function showBook($id) {
        $sql = "SELECT * FROM book WHERE id = :id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([':id' => $id]);
            $book = $query->fetch();
            return $book;
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }
}
?>
