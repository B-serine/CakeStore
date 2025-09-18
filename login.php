<?php

include("db.php");
session_name("cakestore_session");
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['submit'])) {
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_SPECIAL_CHARS);

        $sql = "SELECT * from users WHERE email='$email'";
        $result = mysqli_query($conn, $sql);

        if (!$result || mysqli_num_rows($result) == 0) {
            $login_error = "Email not found. Please check your email or register.";
            $alert_type = "default";
        } else {
            if (mysqli_num_rows($result) > 0)
                $row = mysqli_fetch_assoc($result);

            if (!password_verify($password, $row["password"])) {
                $login_error = "Password wrong!";
                $alert_type = "top";
            } else {
                //session set
                $_SESSION["user_email"] = $row['email'];
                $_SESSION["user_name"] = $row['name'];
                $_SESSION["user_type"] = $row['type'];
                $_SESSION["user_id"] = $row['id'];
                // Successful login logic here
                if ($_SESSION["user_id"]) {
                    if ($_SESSION["user_type"] === 'admin') {
                        header("Location: ./admin/dashboard.php");
                        exit();
                    } else if ($_SESSION["user_type"] === 'user') {
                        header("Location: home.php");
                        exit();
                    }
                }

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

    <link rel="stylesheet" href="css/login.css">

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
                <label for="email" class="form-label">Email:</label>
                <input type="email" id="email" name="email" class="form-input" required>
            </div>
            <div class="form-group">
                <label for="password" class="form-label">Password:</label>
                <input type="password" id="password" name="password" class="form-input" required>
            </div>

            <button type="submit" name="submit" class="login-button">Login</button>

            <div class="register">
                <p class="register_p">Go for registration <a href="register.php" class="register_link"> Register </a>
                </p>
            </div>
        </form>
    </div>
</body>

</html>