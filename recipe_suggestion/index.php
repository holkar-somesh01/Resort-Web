<?php
    session_start(); // Start the session
    include 'db_config.php'; // Include database configuration
?>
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

    <!-- Style CSS -->
    <link rel="stylesheet" href="assets/style.css">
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


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recipe Suggestion</title>
    <link rel="stylesheet" href="styles.css">
    <script src="script.js" defer></script>
</head>
<body>
    <div class="container">
        <h2>Find Recipes Based on Ingredients</h2>
        <form action="suggest_recipe.php" method="POST">
            <textarea name="ingredients" id="ingredients" placeholder="Enter ingredients (comma-separated)..." required></textarea>
            <button type="submit">Find Recipes</button>
        </form>
    </div>
</body>
</html>

