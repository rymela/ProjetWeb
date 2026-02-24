# EspritBook - Library Management System

## Setup Instructions (For Beginners)

### Step 1: Database Setup
1. Start XAMPP (Apache and MySQL)
2. Open phpMyAdmin in your browser: `http://localhost/phpmyadmin`
3. Click on "Import" tab
4. Click "Choose File" and select `database.sql` from your project folder
5. Click "Go" button at the bottom
6. You should see "EspritBook" database created with the Book table and sample data

**OR manually:**
1. Open phpMyAdmin
2. Click "New" to create a new database
3. Name it: `EspritBook`
4. Click the database name
5. Go to "SQL" tab
6. Copy and paste the content from `database.sql`
7. Click "Go"
**Table Structure:**
The `book` table has these columns:
- id (INT, Primary Key, Auto Increment)
- title (VARCHAR 255)
- author (VARCHAR 255)
- publicationDate (DATE)
- language (VARCHAR 10)
- status (VARCHAR 50)
- copies (INT)
- category (VARCHAR 100)
- created_at (TIMESTAMP)
### Step 2: Access the Application
1. Open your browser
2. Go to: `http://localhost/WorkShop/View/BackOffice/showBook.php`
3. You will see the list of all books!

### Step 3: Features Available

#### ✅ View Books
- URL: `showBook.php`
- Shows all books in a table

#### ✅ Add Book
- Click "Add New Book" button
- Fill the form in `addBook.php`
- Submit to save to database

#### ✅ Update Book
- Click "Edit" button next to any book
- Modify the information in `updateBook.php`
- Submit to save changes

#### ✅ Delete Book
- Click "Delete" button next to any book
- Confirm deletion
- Book will be removed from database

### Files Structure
```
WorkShop/
├── config.php                          (Database connection)
├── database.sql                        (SQL to create database)
├── Model/
│   └── Book.php                       (Book class)
├── Controller/
│   └── BookController.php             (CRUD methods)
└── View/
    └── BackOffice/
        ├── addBook.php                (Add form - already exists)
        ├── verficaition.php           (Processes add book)
        ├── showBook.php               (List all books)
        ├── updateBook.php             (Edit book)
        └── deleteBook.php             (Delete book)
```

### CRUD Methods in BookController

1. **listBooks()** - Get all books from database
2. **addBook($book)** - Add a new book
3. **updateBook($book, $id)** - Update book by ID
4. **deleteBook($id)** - Delete book by ID
5. **showBook($id)** - Get one book by ID

### Important Notes
- Make sure XAMPP is running
- Database name: `EspritBook` (case sensitive!)
- Table name: `book` (lowercase!)
- All files use absolute paths with __DIR__
- Keep the folder structure as is

### Troubleshooting
- If you see "Database connection error": Check XAMPP MySQL is running
- If you see "Table not found": Import database.sql again
- If page is blank: Check PHP errors at the top of the page
