<?php
    session_start(); // Start the session
    include 'db_config.php'; // Include database configuration
?>
<?php
$suggestedRecipes = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userIngredients = array_map('trim', explode(",", strtolower($_POST['ingredients'])));

    $sql = "SELECT * FROM recipes";
    $result = $conn->query($sql);

    $recipesWithScores = [];

    while ($row = $result->fetch_assoc()) {
        $recipeIngredients = array_map('trim', explode(",", strtolower($row['ingredients'])));

        // Calculate Jaccard Similarity
        $intersection = count(array_intersect($userIngredients, $recipeIngredients));
        $union = count(array_unique(array_merge($userIngredients, $recipeIngredients)));
        $similarityScore = ($union > 0) ? ($intersection / $union) : 0;

        // Store recipe with its score
        if ($similarityScore > 0) {
            $recipesWithScores[] = [
                'recipe' => $row,
                'score' => $similarityScore
            ];
        }
    }

    // Sort recipes by highest similarity score
    usort($recipesWithScores, fn($a, $b) => $b['score'] <=> $a['score']);

    // Extract only recipe details
    $suggestedRecipes = array_map(fn($r) => $r['recipe'], $recipesWithScores);

    $conn->close();
}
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
                <a class="nav-link" href="/my-masala-meals/about.php">About</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/My-Masala-Meals/contact_us.php">Contact Us</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/recipe_suggestion/index.php">Recipe Suggestion</a>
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
    <title>Suggested Recipes</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>Recipe Recommendations</h2>
        <?php if (!empty($suggestedRecipes)) { ?>
            <div class="recipe-list">
                <?php foreach ($suggestedRecipes as $recipe) { ?>
                    <div class="recipe-card">
                        <h3><?php echo htmlspecialchars($recipe['title']); ?></h3>
                        <p><strong>Ingredients:</strong> <?php echo htmlspecialchars($recipe['ingredients']); ?></p>
                        <p><strong>Instructions:</strong> <?php echo nl2br(htmlspecialchars($recipe['instructions'])); ?></p>
                        <?php if (!empty($recipe['image'])) { ?>
                            <img src="upload image/<?php echo htmlspecialchars($recipe['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($recipe['title']); ?>" width="200">
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
        <?php } else { ?>
            <p>No recipes found with the provided ingredients.</p>
        <?php } ?>
        
        <!-- Back Button -->
        <div class="back-button">
            <a href="/recipe_suggestion/index.php" class="btn">⬅ Back to Home</a>
        </div>
    </div>
    
    <style>
    .back-button {
    margin-top: 20px;
    text-align: center;
}

.back-button a {
    display: inline-block;
    padding: 10px 20px;
    background-color:rgb(0, 0, 0);
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-size: 16px;
    transition: background-color 0.3s ease;
}

.back-button a:hover {
    background-color:rgba(231, 231, 231, 0.07);
}
</style>




</body>
</html>
