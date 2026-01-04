<!DOCTYPE html>
<html>
<head>
    <title>LOGIN</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <style>
        /* Add background image to the page */
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('https://images.pexels.com/photos/30380494/pexels-photo-30380494/free-photo-of-freshly-baked-herb-rolls-in-woven-basket.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
        }

        /* Form styling */
        form {
            background: rgba(255, 255, 255, 0.95); /* Slightly more opacity for clarity */
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.2);
            text-align: center;
            width: 350px;
            max-width: 90%; /* For responsiveness */
        }

        h2 {
            margin-bottom: 20px;
            font-size: 24px;
            color: #333;
        }

        .error {
            color: red;
            font-size: 14px;
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #007bff;
            border: none;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }

        button:hover {
            background: #0056b3;
        }

        .ca {
            display: block;
            margin-top: 15px;
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
        }

        .ca:hover {
            text-decoration: underline;
        }

        .password-container {
            position: relative;
            width: 100%;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 18px;
            color: #666;
        }

        .toggle-password:hover {
            color: #333;
        }

        .forgetpwd {
            background: rgba(255, 255, 255, 0.95); /* Slightly more opacity for clarity */
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.2);
            text-align: center;
            width: 350px;
            max-width: 90%; /* For responsiveness */
            margin-top: 12%;
        }

        /* Forget Password link styling */
        .forget-password-link {
            display: block;
            margin-top: 10px;
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
        }

        .forget-password-link:hover {
            text-decoration: underline;
        }

        /* Non-Responsive styling for "Don't have an account?" text */
        .no-account {
            color: black; /* Black color for text */
            font-size: 14px;
        }

        /* For the responsive Sign Up link (only increases size when clicked) */
        .ca {
            font-size: 14px; /* Default font size */
            transition: font-size 0.3s ease;
        }

        .ca.clicked {
            font-size: 16px; /* Increased font size when clicked */
        }

    </style>
</head>
<body>
    <div class="container">
    <form action="login.php" method="post">
        <h2>LOGIN</h2>
        <?php if (isset($_GET['error'])) { ?>
            <p class="error"><?php echo $_GET['error']; ?></p>
        <?php } ?>
        <label for="uname">User Name</label>
        <input type="text" id="uname" name="uname" placeholder="User Name" required>

        <label for="password">Password</label>
        <div class="password-container">
            <input type="password" id="password" name="password" placeholder="Password" required>
            <span class="toggle-password" onclick="togglePassword()">👁️</span>
        </div>

        <button type="submit">Login</button>

        <!-- Updated Forget Password link -->
        <a href="/My-Masala-Meals/Login-registration-System/forgot-pass.php" class="forget-password-link">Forgot Password?</a>
    </form>

    <div class="forgetpwd">
        <!-- Flex container to align the text and link in one row -->
        <div class="account-link-container">
            <span class="no-account">Don't have an account?</span>
            <a href="signup.php" class="ca">Sign up</a>
        </div>
    </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = event.target;

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.textContent = '🙈';
            } else {
                passwordInput.type = 'password';
                toggleIcon.textContent = '👁️';
            }
        }

        function changeFontSize(event) {
            const signupLink = event.target;
            signupLink.classList.add('clicked'); // Adds the 'clicked' class to increase font size
        }
    </script>
</body>
</html>
