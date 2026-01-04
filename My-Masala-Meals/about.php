<?php
    session_start(); // Start the session
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - My Masala Meals</title>
    <link rel="stylesheet" href="styles.css"> <!-- Link to your CSS file -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Masala Meals</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    
</head>
<body>

 <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top" role="navigation">
    <a class="navbar-brand ml-5" href="/my-masala-meals/index.php">My Masala Meals</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">
        <li class="nav-item active">
                <a class="nav-link" href="/my-masala-meals/index.php#home">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/my-masala-meals/index.php#category">Food Categories</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/my-masala-meals/index.php#food">Food List</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/recipe_suggestion/index.php">Ingredient-Based Recipes</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/my-masala-meals/about.php">About</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/My-Masala-Meals/contact_us.php">Contact Us</a>
            </li>
           

        </ul>

        <div class="form-inline my-2 my-lg-0 ml-auto">
            <?php if (isset($_SESSION['user_name'])) { ?>
                <!-- If Logged In -->
                <span class="navbar-text text-white mr-3">
                    Welcome, <?php echo htmlspecialchars($_SESSION['user_name'], ENT_QUOTES, 'UTF-8'); ?>
                </span>
                <a href="/My-Masala-Meals/Login-registration-System/logout.php" class="btn btn-outline-light">
                    Logout
                </a>
            <?php } else { ?>
                <!-- If Not Logged In -->
                <a href="/My-Masala-Meals/Login-registration-System/index.php" class="btn btn-outline-light mr-2">
                    Login
                </a>
                <a href="/My-Masala-Meals/Login-registration-System/signup.php" class="btn btn-outline-light mr-2">
                    Signup
                </a>
            <?php } ?>

          
        </div>
    </div>
</nav>


<!-- Your page content goes here -->

</body>
</html>

    <section id="home">
        < class="main">
            <div id="carouselExampleCaptions" class="carousel slide" data-ride="carousel">
                <ol class="carousel-indicators">
                    <li data-target="#carouselExampleCaptions" data-slide-to="0" class="active"></li>
                    <li data-target="#carouselExampleCaptions" data-slide-to="1"></li>
                    <li data-target="#carouselExampleCaptions" data-slide-to="2"></li>
                </ol>
                
            </div>
        </div>
    </section>

    <!-- About Us Section -->
    <section id="about" class="mt-5 pt-5">
        <div class="container">
            <h1 class="text-center mb-4"><strong>About Us</strong></h1>
            <div class="row">
                <div class="col-md-6">
                    <h4><strong>Welcome to My Masala Meals!</strong></h4>
                    <p>
                        My Masala Meals is an online platform for food lovers where you can explore various recipes, share your creations, and get inspired for your next meal! Whether you’re a seasoned chef or a beginner in the kitchen, we offer something for everyone.
                    </p>
                    <ul>
                        <li>Explore various food categories like Breakfast, Lunch, Dinner, Appetizers, Desserts, and Fast Foods.</li>
                        <li>Detailed ingredients list and step-by-step instructions for every recipe.</li>
                        <li>Join a community of fellow food lovers and share your culinary creations!</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <img src="https://t3.ftcdn.net/jpg/01/79/59/92/360_F_179599293_7mePKnajSM4bggDa8NkKpcAHKl3pow2l.jpg" class="img-fluid" alt="About Us">
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-md-12">
                    <h4><strong>Our Vision</strong></h4>
                    <p>
                        We aim to make cooking accessible, fun, and easy for everyone. Our goal is to inspire individuals to explore the world of flavors and create memorable meals with their loved ones. Through our platform, we want to build a community of passionate food lovers who can share recipes, tips, and experiences.
                    </p>
                </div>
            </div>
        </div>
    </section>
<!-- Footer Section -->
<footer class="bg-dark text-white text-center py-4 mt-5" id="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-6" id="contact-us">
                <h4><strong>Contact Us</strong></h4>
                <p>Have questions, feedback, or want to share your recipe? Get in touch with us!</p>
                <ul class="list-unstyled" id="contact-list">
                    <li><strong>Email:</strong> <a href="mailto:contact@mymasalameals.com" class="text-white" id="email">contact@mymasalameals.com</a></li>
                    <li><strong>Phone:</strong> <span id="phone">+1 (123) 456-7890</span></li>
                    <li><strong>Address:</strong> <span id="address">123 Spice Street, Flavor Town, 45678</span></li>
                </ul>
            </div>
            <div class="col-md-6" id="follow-us">
                <h4><strong>Follow Us</strong></h4>
                <ul class="list-unstyled d-flex justify-content-center" id="social-media">
                    <li><a href="https://facebook.com" target="_blank" class="text-white mx-3" id="facebook"><i class="fab fa-facebook"></i></a></li>
                    <li><a href="https://twitter.com" target="_blank" class="text-white mx-3" id="twitter"><i class="fab fa-twitter"></i></a></li>
                    <li><a href="https://instagram.com" target="_blank" class="text-white mx-3" id="instagram"><i class="fab fa-instagram"></i></a></li>
                    <li><a href="https://youtube.com" target="_blank" class="text-white mx-3" id="youtube"><i class="fab fa-youtube"></i></a></li>
                </ul>
            </div>
        </div>
        <hr class="border-light" id="footer-divider">
        <p id="footer-rights">&copy; 2025 My Masala Meals. All Rights Reserved.</p>
        <p id="footer-design">Designed with love for food lovers around the world. ❤️🍲</p>
    </div>
</footer>

    
    
    <script src="assets/script.js"></script>
  
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
