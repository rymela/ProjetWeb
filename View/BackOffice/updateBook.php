<?php
include_once __DIR__ . '/../../Controller/BookController.php';
include_once __DIR__ . '/../../Model/Book.php';

$bookController = new bookController();
$error = "";

// Get book id from URL
$id = $_GET['id'] ?? null;

// If form is submitted, update the book
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!empty($_POST['title']) && !empty($_POST['author'])) {
        $book = new Book(
            $_POST['title'],
            $_POST['author'],
            $_POST['publicationDate'],
            $_POST['language'],
            $_POST['status'],
            $_POST['copies'],
            $_POST['category']
        );
        
        $bookController->updateBook($book, $_POST['id']);
        header('Location: showBook.php');
        exit();
    } else {
        $error = "Please fill all required fields";
    }
}

// Get book data to display in form
$book = $bookController->showBook($id);
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" href="assets/images/favicon.svg" type="image/x-icon" />
    <title>Update Book | EspritBook Library Admin</title>

    <!-- ========== All CSS files linkup ========= -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/lineicons.css" />
    <link rel="stylesheet" href="assets/css/materialdesignicons.min.css" />
    <link rel="stylesheet" href="assets/css/fullcalendar.css" />
    <link rel="stylesheet" href="assets/css/main.css" />
  </head>
  <body>
    <!-- ======== Preloader =========== -->
    <div id="preloader">
      <div class="spinner"></div>
    </div>
    <!-- ======== Preloader =========== -->

    <!-- ======== sidebar-nav start =========== -->
    <aside class="sidebar-nav-wrapper">
      <div class="navbar-logo">
        <a href="../Frontoffice/index.html">
          <img src="assets/images/logo/logo.svg" alt="logo" />
        </a>
      </div>
      <nav class="sidebar-nav">
        <ul>
          <li class="nav-item">
            <a href="../Frontoffice/index.html">
              <span class="icon">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M8.74999 18.3333C12.2376 18.3333 15.1364 15.8128 15.7244 12.4941C15.8448 11.8143 15.2737 11.25 14.5833 11.25H9.99999C9.30966 11.25 8.74999 10.6903 8.74999 10V5.41666C8.74999 4.7263 8.18563 4.15512 7.50586 4.27556C4.18711 4.86357 1.66666 7.76243 1.66666 11.25C1.66666 15.162 4.83797 18.3333 8.74999 18.3333Z" />
                  <path
                    d="M17.0833 10C17.7737 10 18.3432 9.43708 18.2408 8.75433C17.7005 5.14918 14.8508 2.29947 11.2457 1.75912C10.5629 1.6568 10 2.2263 10 2.91665V9.16666C10 9.62691 10.3731 10 10.8333 10H17.0833Z" />
                </svg>
              </span>
              <span class="text">Dashboard</span>
            </a>
          </li>
          <li class="nav-item nav-item-has-children">
            <a
              href="#0"
              class=""
              data-bs-toggle="collapse"
              data-bs-target="#ddmenu_books"
              aria-controls="ddmenu_books"
              aria-expanded="true"
              aria-label="Toggle navigation"
            >
              <span class="icon">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M11.8097 1.66667C11.8315 1.66667 11.8533 1.6671 11.875 1.66796V4.16667C11.875 5.43232 12.901 6.45834 14.1667 6.45834H16.6654C16.6663 6.48007 16.6667 6.50186 16.6667 6.5237V16.6667C16.6667 17.5872 15.9205 18.3333 15 18.3333H5.00001C4.07954 18.3333 3.33334 17.5872 3.33334 16.6667V3.33334C3.33334 2.41286 4.07954 1.66667 5.00001 1.66667H11.8097ZM6.66668 7.70834C6.3215 7.70834 6.04168 7.98816 6.04168 8.33334C6.04168 8.67851 6.3215 8.95834 6.66668 8.95834H10C10.3452 8.95834 10.625 8.67851 10.625 8.33334C10.625 7.98816 10.3452 7.70834 10 7.70834H6.66668ZM6.04168 11.6667C6.04168 12.0118 6.3215 12.2917 6.66668 12.2917H13.3333C13.6785 12.2917 13.9583 12.0118 13.9583 11.6667C13.9583 11.3215 13.6785 11.0417 13.3333 11.0417H6.66668C6.3215 11.0417 6.04168 11.3215 6.04168 11.6667ZM6.66668 14.375C6.3215 14.375 6.04168 14.6548 6.04168 15C6.04168 15.3452 6.3215 15.625 6.66668 15.625H13.3333C13.6785 15.625 13.9583 15.3452 13.9583 15C13.9583 14.6548 13.6785 14.375 13.3333 14.375H6.66668Z" />
                  <path
                    d="M13.125 2.29167L16.0417 5.20834H14.1667C13.5913 5.20834 13.125 4.74197 13.125 4.16667V2.29167Z" />
                </svg>
              </span>
              <span class="text">Books Management</span>
            </a>
            <ul id="ddmenu_books" class="collapse show dropdown-nav">
              <li>
                <a href="addBook.php">Add Book</a>
              </li>
              <li>
                <a href="showBook.php">View Books</a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="../Frontoffice/index.html">
              <span class="icon">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M14.9211 10.1294C15.1652 9.88534 15.1652 9.48967 14.9211 9.24559L10.7544 5.0789C10.5103 4.83482 10.1147 4.83482 9.87057 5.0789C9.62649 5.32297 9.62649 5.71871 9.87057 5.96278L12.9702 9.06251H1.97916C1.63398 9.06251 1.35416 9.34234 1.35416 9.68751C1.35416 10.0327 1.63398 10.3125 1.97916 10.3125H12.9702L9.87057 13.4123C9.62649 13.6563 9.62649 14.052 9.87057 14.2961C10.1147 14.5402 10.5103 14.5402 10.7544 14.2961L14.9211 10.1294Z" />
                  <path
                    d="M11.6383 15.18L15.805 11.0133C16.5373 10.2811 16.5373 9.09391 15.805 8.36166L11.6383 4.195C11.2722 3.82888 10.7923 3.64582 10.3125 3.64582V3.02082C10.3125 2.10035 11.0587 1.35416 11.9792 1.35416H16.9792C17.8997 1.35416 18.6458 2.10035 18.6458 3.02082V16.3542C18.6458 17.2747 17.8997 18.0208 16.9792 18.0208H11.9792C11.0587 18.0208 10.3125 17.2747 10.3125 16.3542V15.7292C10.7923 15.7292 11.2722 15.5461 11.6383 15.18Z" />
                </svg>
              </span>
              <span class="text">Back to FrontOffice</span>
            </a>
          </li>
        </ul>
      </nav>
    </aside>
    <div class="overlay"></div>
    <!-- ======== sidebar-nav end =========== -->

    <!-- ======== main-wrapper start =========== -->
    <main class="main-wrapper">
      <!-- ========== header start ========== -->
      <header class="header">
        <div class="container-fluid">
          <div class="row">
            <div class="col-lg-5 col-md-5 col-6">
              <div class="header-left d-flex align-items-center">
                <div class="menu-toggle-btn mr-15">
                  <button id="menu-toggle" class="main-btn primary-btn btn-hover">
                    <i class="lni lni-chevron-left me-2"></i> Menu
                  </button>
                </div>
              </div>
            </div>
            <div class="col-lg-7 col-md-7 col-6">
              <div class="header-right">
                <!-- profile start -->
                <div class="profile-box ml-15">
                  <button class="dropdown-toggle bg-transparent border-0" type="button" id="profile"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="profile-info">
                      <div class="info">
                        <div class="image">
                          <img src="assets/images/profile/profile-image.png" alt="" />
                        </div>
                        <div>
                          <h6 class="fw-500">Library Admin</h6>
                          <p>Administrator</p>
                        </div>
                      </div>
                    </div>
                  </button>
                  <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profile">
                    <li>
                      <a href="#0"> <i class="lni lni-cog"></i> Settings </a>
                    </li>
                    <li class="divider"></li>
                    <li>
                      <a href="#0"> <i class="lni lni-exit"></i> Sign Out </a>
                    </li>
                  </ul>
                </div>
                <!-- profile end -->
              </div>
            </div>
          </div>
        </div>
      </header>
      <!-- ========== header end ========== -->

      <!-- ========== form section start ========== -->
      <section class="tab-components">
        <div class="container-fluid">
          <!-- ========== title-wrapper start ========== -->
          <div class="title-wrapper pt-30">
            <div class="row align-items-center">
              <div class="col-md-6">
                <div class="title">
                  <h2>Update Book</h2>
                </div>
              </div>
              <!-- end col -->
              <div class="col-md-6">
                <div class="breadcrumb-wrapper">
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a href="#0">Dashboard</a>
                      </li>
                      <li class="breadcrumb-item"><a href="showBook.php">Books</a></li>
                      <li class="breadcrumb-item active" aria-current="page">
                        Update Book
                      </li>
                    </ol>
                  </nav>
                </div>
              </div>
              <!-- end col -->
            </div>
            <!-- end row -->
          </div>
          <!-- ========== title-wrapper end ========== -->

          <!-- ========== form-elements-wrapper start ========== -->
          <div class="form-elements-wrapper">
            <div class="row">
              <div class="col-lg-12">
                <!-- input style start -->
                <div class="card-style mb-30">
                  <h6 class="mb-25">Book Information</h6>
                  
                  <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                  <?php endif; ?>
                  
                  <form method="POST">
                    <input type="hidden" name="id" value="<?php echo $book['id']; ?>">
                    
                    <div class="row">
                      <div class="col-md-6">
                        <div class="input-style-1">
                          <label>Title</label>
                          <input type="text" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" placeholder="Enter book title" required />
                        </div>
                      </div>
                      <!-- end col -->
                      <div class="col-md-6">
                        <div class="input-style-1">
                          <label>Author</label>
                          <input type="text" name="author" value="<?php echo htmlspecialchars($book['author']); ?>" placeholder="Enter author's name" required />
                        </div>
                      </div>
                      <!-- end col -->
                      <div class="col-md-6">
                        <div class="input-style-1">
                          <label>Publication Date</label>
                          <input type="date" name="publicationDate" value="<?php echo $book['publicationDate']; ?>" />
                        </div>
                      </div>
                      <!-- end col -->
                      <div class="col-md-6">
                        <div class="select-style-1">
                          <label>Category</label>
                          <div class="select-position">
                            <select name="category">
                              <option value="">Select category</option>
                              <option <?php echo ($book['category'] == 'Science') ? 'selected' : ''; ?>>Science</option>
                              <option <?php echo ($book['category'] == 'Literature') ? 'selected' : ''; ?>>Literature</option>
                              <option <?php echo ($book['category'] == 'Technology') ? 'selected' : ''; ?>>Technology</option>
                              <option <?php echo ($book['category'] == 'History') ? 'selected' : ''; ?>>History</option>
                              <option <?php echo ($book['category'] == 'Arts') ? 'selected' : ''; ?>>Arts</option>
                            </select>
                          </div>
                        </div>
                      </div>
                      <!-- end col -->
                      <div class="col-md-6">
                        <div class="select-style-1">
                          <label>Status</label>
                          <div class="select-position">
                            <select name="status">
                              <option value="">Select status</option>
                              <option <?php echo ($book['status'] == 'Disponible') ? 'selected' : ''; ?>>Disponible</option>
                              <option <?php echo ($book['status'] == 'Indisponible') ? 'selected' : ''; ?>>Indisponible</option>
                            </select>
                          </div>
                        </div>
                      </div>
                      <!-- end col -->
                      <div class="col-md-6">
                        <div class="input-style-1">
                          <label>Number of Copies</label>
                          <input type="number" name="copies" value="<?php echo $book['copies']; ?>" placeholder="Enter number of copies" min="0" />
                        </div>
                      </div>
                      <!-- end col -->
                      <div class="col-12">
                        <div class="card-style mb-30">
                          <h6 class="mb-15">Language</h6>
                          <div class="form-check radio-style mb-20">
                            <input class="form-check-input" type="radio" name="language" value="AN" id="languageAN" 
                              <?php echo ($book['language'] == 'AN') ? 'checked' : ''; ?> />
                            <label class="form-check-label" for="languageAN">
                              English (AN)</label>
                          </div>
                          <!-- end radio -->
                          <div class="form-check radio-style mb-20">
                            <input class="form-check-input" type="radio" name="language" value="FR" id="languageFR" 
                              <?php echo ($book['language'] == 'FR') ? 'checked' : ''; ?> />
                            <label class="form-check-label" for="languageFR">
                              French (FR)</label>
                          </div>
                          <!-- end radio -->
                        </div>
                      </div>
                      <!-- end col -->
                      <div class="col-12">
                        <button type="submit" class="main-btn primary-btn btn-hover">
                          Update Book
                        </button>
                        <a href="showBook.php" class="main-btn danger-btn-outline btn-hover ms-2">
                          Cancel
                        </a>
                      </div>
                    </div>
                    <!-- end row -->
                  </form>
                </div>
                <!-- end card -->
              </div>
              <!-- end col -->
            </div>
            <!-- end row -->
          </div>
          <!-- ========== form-elements-wrapper end ========== -->
        </div>
        <!-- end container -->
      </section>
      <!-- ========== form section end ========== -->

      <!-- ========== footer start =========== -->
      <footer class="footer">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-6 order-last order-md-first">
              <div class="copyright text-center text-md-start">
                <p class="text-sm">
                  © 2026 EspritBook University Library. All rights reserved.
                </p>
              </div>
            </div>
            <!-- end col-->
            <div class="col-md-6">
              <div class="terms d-flex justify-content-center justify-content-md-end">
                <a href="#0" class="text-sm">Term & Conditions</a>
                <a href="#0" class="text-sm ml-15">Privacy & Policy</a>
              </div>
            </div>
          </div>
          <!-- end row -->
        </div>
        <!-- end container -->
      </footer>
      <!-- ========== footer end =========== -->
    </main>
    <!-- ======== main-wrapper end =========== -->

    <!-- ========= All Javascript files linkup ======== -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/Chart.min.js"></script>
    <script src="assets/js/dynamic-pie-chart.js"></script>
    <script src="assets/js/moment.min.js"></script>
    <script src="assets/js/fullcalendar.js"></script>
    <script src="assets/js/jvectormap.min.js"></script>
    <script src="assets/js/world-merc.js"></script>
    <script src="assets/js/polyfill.js"></script>
    <script src="assets/js/main.js"></script>
  </body>
</html>