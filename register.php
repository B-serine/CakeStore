<?php

include("db.php");
session_name("cakestore_session");
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['submit'])) {
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_SPECIAL_CHARS);
        $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
        $address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_SPECIAL_CHARS);
        $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_NUMBER_INT);
        $type = "user";
        $hash = password_hash($password, PASSWORD_DEFAULT);
        // $hash1 = password_hash("admina321", PASSWORD_DEFAULT);


        // Check if email already exists
        $check_sql = "SELECT * FROM users WHERE email='$email'";
        $check_result = mysqli_query($conn, $check_sql);
        if ($check_result && mysqli_num_rows($check_result) > 0) {
            $login_error = "Email already exists. Please use another email or login.";
            $alert_type = "top";
        } else {
            //session (never store password or hash in session)
            $_SESSION["user_email"] = $email; // Store the user's email
            $_SESSION["user_name"] = $name;   // Store the user's name for display
            $_SESSION["user_type"] = $type;   // Store the user's type (e.g., "user", "admin")
            $_SESSION["user_id"] = $row['id'];

            //this was used to inter the admin with tha hash password used only one time
            //  $sql1 = "INSERT INTO users (name,email,password,type) VALUES ('admina','admina123@gmail.com','$hash1','admin')";
            //  mysqli_query($conn, $sql1);


            $sql = "INSERT INTO users (name,email,password,type,address,phone) VALUES ('$name','$email','$hash','$type','$address','$phone')";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                // Registration successful, redirect always to home since the admin will not register but just login
                header("Location: home.php");
                exit();
            } else {
                $login_error = "Registration failed. Please try again.";
                $alert_type = "default";
            }
        }
    }

}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cake Pop Shop</title>
    <link rel="icon" type="image/x-icon" href="assets/images/cake.png">

    <link rel="stylesheet" href="css/register.css">

</head>

<body
    style="background-image: url('assets/images/back2.jpeg'); background-repeat: no-repeat; background-size: cover; background-position: center center; background-attachment: fixed; background-color: #f0f0f0;">


    <!-- if the email false -->




    <div class="login-container">
        <?php if (!empty($login_error)): ?>
            <?php if (isset($alert_type) && $alert_type == "top"): ?>
                <div class="custom-alert-top">
                    <?php echo $login_error; ?>
                    <span class="close-alert-red" onclick="this.parentElement.style.display='none';">&times;</span>
                </div>
            <?php else: ?>
                <div class="custom-alert">
                    <?php echo $login_error; ?>
                    <span class="close-alert" onclick="this.parentElement.style.display='none';">&times;</span>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <form class="login-form" action="<?php htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post">
            <h2 class="login-title">Sweet Entry</h2>
            <div class="form-group">
                <label for="name" class="form-label">name:</label>
                <input type="text" id="name" name="name" class="form-input" required>
            </div>
            <div class="form-group">
                <label for="email" class="form-label">Email:</label>
                <input type="email" id="email" name="email" class="form-input" required>
            </div>
            <div class="form-group">
                <label for="password" class="form-label">Password:</label>
                <input type="password" id="password" name="password" class="form-input" required>
            </div>
            <div class="form-group">
                <label for="address" class="form-label">address:</label>
                <textarea id="address" name="address" class="form-input" required>  </textarea>
            </div>
            <div class="form-group">
                <label for="phone" class="form-label">Phone:</label>
                <input type="number" id="phone" name="phone" class="form-input" required>
            </div>


            <button type="submit" name="submit" class="login-button">Register</button>

            <div class="register">
                <p class="register_p">Already have an acount : <a href="login.php" class="register_link"> Login </a></p>
            </div>
        </form>
    </div>
</body>

</html>