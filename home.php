<?php 
// Include your database connection file
include_once('config.php');

// Start session to manage user login state
session_start();

// Fetch movies data from the database
$sql = "SELECT * FROM movies";
$selectMovies = $conn->prepare($sql);
$selectMovies->execute();
$movies_data = $selectMovies->fetchAll();

// Check if user is logged in, and get the user data
$user_logged_in = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
  <meta name="description" content="">
  <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
  <meta name="generator" content="Hugo 0.88.1">
  <link rel="icon" href="/docs/5.1/assets/img/favicons/favicon-32x32.png" sizes="32x32" type="image/png">
  <link rel="icon" href="/docs/5.1/assets/img/favicons/favicon-16x16.png" sizes="16x16" type="image/png">
  <link rel="manifest" href="/docs/5.1/assets/img/favicons/manifest.json">
  <link rel="mask-icon" href="/docs/5.1/assets/img/favicons/safari-pinned-tab.svg" color="#7952b3">
  <link rel="icon" href="/docs/5.1/assets/img/favicons/favicon.ico">
  <meta name="theme-color" content="#7952b3">
  <style>
    /* Sidebar custom styles */
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      bottom: 0;
      width: 250px;
      background-color: #343a40;
      color: white;
      padding-top: 20px;
    }
    .sidebar a {
      color: white;
      text-decoration: none;
      padding: 10px 15px;
      display: block;
    }
    .sidebar a:hover {
      background-color: #555;
    }
    .content-area {
      margin-left: 260px;
      padding: 20px;
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4 class="text-center text-white">Movie Gallery</h4>
    <a href="home.php">Home</a>
    <a href="bookings.php">Bookings</a>
    <?php if ($user_logged_in): ?>
      <a href="logout.php" class="btn btn-danger ms-auto">Sign Out</a>
    <?php else: ?>
      <a href="login.php" class="btn btn-primary ms-auto">Sign In</a>
    <?php endif; ?>
  </div>

  <!-- Main Content Area -->
  <div class="content-area">
    <!-- Navbar for page header -->
    <div class="navbar navbar-dark bg-dark shadow-sm">
      <div class="container">
        <a href="home.php" class="navbar-brand d-flex align-items-center">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" aria-hidden="true" class="me-2" viewBox="0 0 24 24">
            <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/>
          </svg>
          <strong>Welcome to Movie Gallery</strong>
        </a>
      </div>
    </div>

    <!-- Page Content -->
    <section class="py-5 text-center container">
      <div class="row py-lg-5">
        <div class="col-lg-6 col-md-8 mx-auto">
          <h1 class="fw-light">Discover Movies</h1>
          <p class="lead text-muted">Browse and explore your favorite movies! You can also manage your bookings from the sidebar.</p>
        </div>
      </div>
    </section>

    <!-- Movie Cards Section -->
    <div class="album py-5 bg-light">
      <div class="container">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">

          <?php foreach ($movies_data as $movie_data): ?>
          <div class="col">
            <div class="card shadow-sm">
              <img src="movie_images/<?php echo $movie_data['movie_image']; ?>" height="350" class="card-img-top">
              <div class="card-body">
                <h4><?php echo $movie_data['movie_name']; ?></h4>
                <p class="card-text"><?php echo $movie_data['movie_desc']; ?></p>
                <div class="d-flex justify-content-between align-items-center">
                  <div class="btn-group">
                    <a href="details.php?id=<?php echo $movie_data['id']; ?>" class="btn btn-sm btn-outline-secondary">View</a>
                    <?php if ($user_logged_in): ?>
                      <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == true): ?>
                        <a href="edit.php?id=<?php echo $movie_data['id']; ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                      <?php else: ?>
                        <a href="addToCart.php?id=<?php echo $movie_data['id']; ?>" class="btn btn-sm btn-outline-secondary">Add to Cart</a>
                      <?php endif; ?>
                    <?php endif; ?>
                  </div>
                  <small class="text-muted">Rating: <?php echo $movie_data['movie_rating']; ?></small>
                  <small class="text-muted"><?php echo $movie_data['movie_quality']; ?></small>
                </div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>

        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-4 bg-dark text-white">
      <p>&copy; 2025 Movie Gallery. All Rights Reserved.</p>
    </footer>
  </div>

</body>
</html>
