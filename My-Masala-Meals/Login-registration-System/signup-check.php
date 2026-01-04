</html><?php 
session_start(); 
include "db_conn.php";

if (isset($_POST['uname']) && isset($_POST['password'])
    && isset($_POST['name']) && isset($_POST['re_password']) && isset($_POST['email'])) {

    function validate($data) {
       $data = trim($data);
       $data = stripslashes($data);
       $data = htmlspecialchars($data);
       return $data;
    }

    // Get form data and validate it
    $uname = validate($_POST['uname']);
    $pass = validate($_POST['password']);
    $re_pass = validate($_POST['re_password']);
    $name = validate($_POST['name']);
    $email = validate($_POST['email']);

    $user_data = 'uname='. $uname. '&name='. $name. '&email='. $email;

    // Validation checks
    if (empty($uname)) {
        header("Location: signup.php?error=User Name is required&$user_data");
        exit();
    } 
    // Username validation (5-15 characters, only letters and numbers)
    else if (!preg_match("/^[A-Za-z0-9]{5,15}$/", $uname)) {
        header("Location: signup.php?error=Username must be 5-15 characters long and contain only letters and numbers&$user_data");
        exit();
    }

    if (empty($pass)) {
        header("Location: signup.php?error=Password is required&$user_data");
        exit();
    } 
    else if (empty($re_pass)) {
        header("Location: signup.php?error=Re Password is required&$user_data");
        exit();
    } 
    else if (empty($name)) {
        header("Location: signup.php?error=Name is required&$user_data");
        exit();
    } 
    // Name validation (Only letters and spaces allowed)
    else if (!preg_match("/^[A-Za-z\s]+$/", $name)) {
        header("Location: signup.php?error=Name can only contain letters and spaces&$user_data");
        exit();
    }

    if (empty($email)) {
        header("Location: signup.php?error=Email is required&$user_data");
        exit();
    } 
    // Email validation
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: signup.php?error=Invalid email format&$user_data");
        exit();
    }

    if ($pass !== $re_pass) {
        header("Location: signup.php?error=The confirmation password does not match&$user_data");
        exit();
    }

    // Hash the password
    $pass = md5($pass);
    

    // Check if the username or email already exists
    $sql = "SELECT * FROM users WHERE user_name='$uname' OR email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        header("Location: signup.php?error=The username or email is already taken&$user_data");
        exit();
    } else {
        // Insert new user into the database
        $sql2 = "INSERT INTO users(user_name, password, name, email) VALUES('$uname', '$pass', '$name', '$email')";
        $result2 = mysqli_query($conn, $sql2);
        if ($result2) {
            // Redirect to the index.php after successful signup
            header("Location: /My-Masala-Meals/Login-registration-System/index.php");
            exit();
        } else {
            header("Location: signup.php?error=Unknown error occurred&$user_data");
            exit();
        }
    }
} else {
    header("Location: signup.php");
    exit();
}
?>