<?php 
// Start the session at the beginning of the script
session_start();

// Include necessary files
include('conn/conn.php'); 
include('assets/modal.php'); 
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
                <a class="nav-link" href="#home">Home <span class="sr-only">(current)</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#category">Food Categories</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#food">Food List</a>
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
        <div class="main">
            <div id="carouselExampleCaptions" class="carousel slide" data-ride="carousel">
                <ol class="carousel-indicators">
                    <li data-target="#carouselExampleCaptions" data-slide-to="0" class="active"></li>
                    <li data-target="#carouselExampleCaptions" data-slide-to="1"></li>
                    <li data-target="#carouselExampleCaptions" data-slide-to="2"></li>
                </ol>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="image/bg4.jpg" class="d-block w-100" alt="...">
                        <div class="carousel-caption d-none d-md-block">
                            <h1 class="caption"><strong>🌟 Welcome to Masala Meals! 🌟</strong></h1>
                            <p class="caption caption-p">Create, share, and enjoy delicious recipes effortlessly! 🥘✨ Add your dishes, ingredients 🛒, and steps 📋 for a delightful cooking experience. 🍽️💛</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="image/bg3.jpg" class="d-block w-100" alt="...">d
                        <div class="carousel-caption d-none d-md-block">
                            <h1 class="caption"><strong>🍴 Stay With Us 🌟</strong></h5>
                            <p class="caption caption-p">Spice up your cooking with Masala Meals! 🍳✨ Join us for flavorful recipes, meal prep tips, and kitchen fun. Let’s make every meal unforgettable! 🍲✨</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="image/bg5.jpg" class="d-block w-100" alt="...">
                        <div class="carousel-caption d-none d-md-block">
                            <h1 class="caption"><strong>🥘 Bring Flavor Home with Masala Meals!</strong></h1>
                            <p class="caption caption-p">✨ Share your own creations or discover new favorites.🌍 Connect with food lovers and celebrate the art of cooking.Let’s make every meal an unforgettable experience! 🍴💛</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container mt-5">
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="image/card1.jpg" class="card-img-top" alt="...">
                            <div class="card-body">
                                <h4 class="card-title text-center"><strong>Ingredients List</strong></h4>
                                <p class="card-text text-center">This should be detailed and include important information to tell the user how much of each ingredient they should be using.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="image/card2.jpg" class="card-img-top" alt="...">
                            <div class="card-body">
                                <h4 class="card-title text-center"><strong>Foods List</strong></h4>
                                <p class="card-text text-center">This is typically the name of the food the user will be making when they follow the recipe.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="image/card3.jpg" class="card-img-top" alt="...">
                            <div class="card-body">
                                <h4 class="card-title text-center"><strong>Prodedures</strong></h4>
                                <p class="card-text text-center">These are the steps the user should take and are numbered and ordered chronologically in the way they should be done.</p>
                            </div>
                        </div>
                    </div>
                </div>   
            </div>
        </div>
    </section>



<!-- Category Area -->
    <h1 class="text-center"><strong>food categories</strong></h1>
    <section id="category">
     <div id="category" class="container mt-5">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="image/breakfast.jpg" class="card-img-top" alt="Breakfast Recipes" style="height: 240px">
                    <div class="card-body">
                        <h5 class="card-title text-center"><strong>Breakfast Recipes</strong></h5>
                        <a class="btn btn-dark btn-block" data-toggle="modal" data-target="#breakfastModal">View List</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="image/lunch.jpg" class="card-img-top" alt="Lunch Recipes" style="height: 240px">
                    <div class="card-body">
                        <h5 class="card-title text-center"><strong>Lunch Recipes</strong></h5>
                        <a class="btn btn-dark btn-block" data-toggle="modal" data-target="#lunchModal">View List</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="image/dinner.jpg" class="card-img-top" alt="Dinner Recipes" style="height: 240px">
                    <div class="card-body">
                        <h5 class="card-title text-center"><strong>Dinner Recipes</strong></h5>
                        <a class="btn btn-dark btn-block" data-toggle="modal" data-target="#dinnerModal">View List</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="image/appetizer.jpg" class="card-img-top" alt="Appetizer Recipes" style="height: 240px">
                    <div class="card-body">
                        <h5 class="card-title text-center"><strong>Appetizer Recipes</strong></h5>
                        <a class="btn btn-dark btn-block" data-toggle="modal" data-target="#appetizerModal">View List</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="image/dessert.jpeg" class="card-img-top" alt="Dessert Recipes" style="height: 240px">
                    <div class="card-body">
                        <h5 class="card-title text-center"><strong>Dessert Recipes</strong></h5>
                        <a class="btn btn-dark btn-block" data-toggle="modal" data-target="#dessertModal">View List</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="image/fastfood.jpg" class="card-img-top" alt="Fast Food Recipes" style="height: 240px">
                    <div class="card-body">
                        <h5 class="card-title text-center"><strong>Fast Food Recipes</strong></h5>
                        <a class="btn btn-dark btn-block" data-toggle="modal" data-target="#fastFoodModal">View List</a>
                    </div>
                </div>
            </div>
        </div>   
    </div>
</section>

   
<!-- food list section  -->

    <section id="food">
        <div class="card card-food-list">
            <h1 class="text-center"><strong>Food Lists</strong></h1>
            <div class="mt-4">
                <div class="row">
                    <div class="col-md-2 mr-auto">
                        <button type="button" class="btn btn-add-food btn-secondary" data-toggle="modal" data-target="#addRecipeModal">Add Recipe</button>
                    </div>
                    <div class="col-md-2">
                        <input class="form-control p-4" type="text" id="searchInput" placeholder="Search...">
                    </div>
                </div>
            </div>

            
            <table id="foodListTable" class="table table-responsive mt-4" style="text-align:center;">
                <thead>
                    <tr>
                    <th scope="col" style="width: 10%;">Food ID</th>
                    <th scope="col" style="width: 10%;">Recipe Image</th>
                    <th scope="col" style="width: 10%;">Recipe Name</th>
                    <th scope="col" style="width: 10%;">Category</th>
                    <th scope="col" style="width: 10%;">Action</th>
                    </tr>
                </thead>
                <tbody>

                    <?php 
                    
                    $stmt = $conn->prepare("
                        SELECT * 
                        FROM 
                            `tbl_recipe`
                        LEFT JOIN
                            `tbl_category` ON
                            `tbl_recipe`.`tbl_category_id` = `tbl_category`.`tbl_category_id` 
                        ");
                    $stmt->execute();

                    $result = $stmt->fetchAll();

                    foreach ($result as $row) {
                        $recipeID = $row['tbl_recipe_id'];
                        $categoryID = $row['tbl_category_id'];
                        $categoryName = $row['category_name'];
                        $recipeImage = $row['recipe_image'];
                        $recipeName = $row['recipe_name'];
                        $recipeIngredients = $row['recipe_ingredients'];
                        $recipeProcedure = $row['recipe_procedure'];
                        ?>

                        <tr>
                            <th id="recipeID-<?= $recipeID ?>"><?php echo $recipeID ?></th>
                            <td id="recipeImage-<?= $recipeID ?>"><img src="/My-Masala-Meals/uploads/<?php echo $recipeImage ?>" class="img-fluid" style="height: 50px; width: 90px" alt="Recipe Image"></td>
                            <td id="recipeName-<?= $recipeID ?>"><?php echo $recipeName ?></td>
                            <td id="categoryName-<?= $recipeID ?>"><?php echo $categoryName ?></td>
                            <td id="recipeIngredients-<?= $recipeID ?>" hidden><?php echo $recipeIngredients ?></td>
                            <td id="recipeProcedure-<?= $recipeID ?>" hidden><?php echo $recipeProcedure ?></td>
                           
                            <td>
                                <button type="button" onclick="view_recipe('<?php echo $recipeID ?>')" title="View"><i class="fa-solid fa-list p-1"></i></button>
                                <!-- <button type="button" onclick="update_recipe('<?php echo $recipeID ?>')" title="Edit"><i class="fa-solid fa-pencil p-1"></i></button> -->
                                <!-- <button type="button" onclick="delete_recipe('<?php echo $recipeID ?>')" title="Delete"><i class="fa-solid fa-trash p-1"></i></button> -->
                            </td>
                        </tr>

                        <?php
                    }
                    ?>
                    
                </tbody>
            </table>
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



</body>
</html>