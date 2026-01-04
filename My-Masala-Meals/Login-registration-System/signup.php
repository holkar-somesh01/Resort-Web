<!DOCTYPE html>
<html>
<head>
    <title>SIGN UP</title>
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
            background: url('https://images.pexels.com/photos/1640773/pexels-photo-1640773.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
        }

        /* Form styling */
        form {
            background: rgba(255, 255, 255, 0.95); /* Semi-transparent white background */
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

        .success {
            color: green;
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
        input[type="password"],
        input[type="email"] {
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

        /* Add error message styling */
        .error-message {
            color: red;
            font-size: 14px;
            margin-top: 5px;
        }
    </style>
    
    <script>
        function validateName() {
            var nameInput = document.getElementById("name");
            var nameError = document.getElementById("nameError");

            // Regular expression to allow only alphabets and spaces
            var regex = /^[A-Za-z\s]+$/;

            if (!regex.test(nameInput.value)) {
                nameError.textContent = "Name can only contain letters and spaces.";
                nameInput.style.borderColor = "red";
            } else {
                nameError.textContent = "";
                nameInput.style.borderColor = "#ccc"; // Reset border color
            }
        }
    </script>
       <script>
        function validateUsername() {
            var uname = document.getElementById("uname");
            var unameError = document.getElementById("unameError");

            var regex = /^[A-Za-z0-9]{5,15}$/;
            if (!regex.test(uname.value)) {
                unameError.textContent = "Username must be 5-15 characters and contain only letters and numbers.";
                uname.style.borderColor = "red";
            } else {
                unameError.textContent = "";
                uname.style.borderColor = "#ccc";
            }
        }
    </script>
</head>
<body>
    <form action="signup-check.php" method="post">
        <h2>SIGN UP</h2>
        <?php if (isset($_GET['error'])) { ?>
            <p class="error"><?php echo $_GET['error']; ?></p>
        <?php } ?>

        <?php if (isset($_GET['success'])) { ?>
            <p class="success"><?php echo $_GET['success']; ?></p>
        <?php } ?>

        <label for="name">Name</label>
        <?php if (isset($_GET['name'])) { ?>
            <input type="text" 
                   id="name"
                   name="name" 
                   placeholder="Name"
                   value="<?php echo $_GET['name']; ?>" 
                   required
                   oninput="validateName()"><br>
        <?php } else { ?>
            <input type="text" 
                   id="name"
                   name="name" 
                   placeholder="Name" 
                   required
                   oninput="validateName()"><br>
        <?php } ?>
        <!-- Error message for invalid name -->
        <p id="nameError" class="error-message"></p>

        <label for="uname">User Name</label>
        <?php if (isset($_GET['uname'])) { ?>
            <input type="text" 
                   id="uname"
                   name="uname" 
                   placeholder="User Name"
                   value="<?php echo $_GET['uname']; ?>" required><br>
        <?php } else { ?>
            <input type="text" 
                   id="uname"
                   name="uname" 
                   placeholder="User Name" required><br>
        <?php }?>

        <label for="email">Email</label>
        <?php if (isset($_GET['email'])) { ?>
            <input type="email" 
                   id="email"
                   name="email" 
                   placeholder="Email Address"
                   value="<?php echo $_GET['email']; ?>" required><br>
        <?php } else { ?>
            <input type="email" 
                   id="email"
                   name="email" 
                   placeholder="Email Address" required><br>
        <?php }?>

        <label for="password">Password</label>
        <input type="password" 
               id="password"
               name="password" 
               placeholder="Password" required><br>

        <label for="re_password">Re-enter Password</label>
        <input type="password" 
               id="re_password"
               name="re_password" 
               placeholder="Re-enter Password" required><br>

        <button type="submit">Sign Up</button>
        <a href="index.php" class="ca">Already have an account?</a>
    </form>
</body>