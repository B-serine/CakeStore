<?php
include("../db.php");
session_name("cakestore_session");
session_start();
$alert_message = ''; // Initialize alert message to be empty


//this is used so that if we type the url of the dashboard in the serc bar can not reach it unless we log it
if ($_SESSION["user_id"]) {
    if ($_SESSION["user_type"] === 'admin') {
        if (isset($_POST['submit'])) {



            $category = filter_input(INPUT_POST, 'category', FILTER_SANITIZE_SPECIAL_CHARS);
            $flavor = filter_input(INPUT_POST, 'flavor', FILTER_SANITIZE_SPECIAL_CHARS);
            $cake_name = filter_input(INPUT_POST, 'cake_name', FILTER_SANITIZE_SPECIAL_CHARS);
            $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_SPECIAL_CHARS);
            $price = filter_input(INPUT_POST, 'price', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION); // Use FLOAT for price
            $image = $_FILES['cake_image'];
            $file_ok = true; // Use a flag to track if the file checks pass

            // Check for upload errors
            if ($image['error'] !== UPLOAD_ERR_OK) {
                // Handle the error (e.g., file too big, no file selected)
                $alert_message = '<div id="alert-message" class="alert error">File upload failed.</div>';
                $file_ok = false;
            }
            if ($file_ok) {
                // Check the file type (MIME type)
                $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                $file_type = $image['type'];

                if (!in_array($file_type, $allowed_types)) {

                    $alert_message = '<div id="alert-message" class="alert error">Invalid file type. Only JPG, PNG, and GIF are allowed ! </div>';
                }
            }

            if ($file_ok) {     // Check the file extension (for an extra layer of security)
                $file_extension = pathinfo($image['name'], PATHINFO_EXTENSION);
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

                if (!in_array($file_extension, $allowed_extensions)) {
                    $alert_message = '<div id="alert-message" class="alert error">Invalive file extension.</div>';
                    $file_ok = false;

                }
            }

            // Check the file size (e.g., max 5MB)
            $max_size = 5 * 1024 * 1024; // 5 MB in bytes
            if ($image['size'] > $max_size) {

                $alert_message = '<div id="alert-message" class="alert error">File is too large. Maximum size is 5MB.</div>';
            }
            if ($file_ok) {
                // Generate a unique filename
                $new_file_name = uniqid('cake_img_', true) . '.' . $file_extension;

                // Define the permanent upload directory
                $upload_dir = '../uploads/';

                // Move the file
                if (move_uploaded_file($image['tmp_name'], $upload_dir . $new_file_name)) {
                    $alert_message = '<div id="alert-message" class="alert success">File Uploaded succefully.</div>';
                    $sql = "INSERT INTO cake (`cake_name`, `flavor`, `category`, `image`, `price`, `description`) VALUES (?, ?, ?, ?, ?, ?)";
                    $stmt = mysqli_prepare($conn, $sql);
                    if ($stmt === false) {
                        $alert_message = '<div id="alert-message" class="alert error">Database query preparation failed: ' . mysqli_error($conn) . '</div>';
                    } else {
                        // Bind the parameters (6 variables, 1 double, 5 strings)
                        mysqli_stmt_bind_param($stmt, "ssssds", $cake_name, $flavor, $category, $new_file_name, $price, $description);

                        // Execute the statement
                        if (mysqli_stmt_execute($stmt)) {
                            $alert_message = '<div id="alert-message" class="alert success">Item added successfully!</div>';
                        } else {
                            $alert_message = '<div id="alert-message" class="alert error">Error adding item: ' . mysqli_error($conn) . '</div>';
                        }

                        // Close the statement
                        mysqli_stmt_close($stmt);
                    }
                } else {
                    $alert_message = '<div id="alert-message" class="alert error">File upload failed.</div>';
                }
            }
        }
    } else if (isset($_SESSION["user_type"]) && $_SESSION["user_type"] === 'user') {
        header("Location: ../home.php");
        exit();
    } else {
        header("Location: ../login.php");
        exit();
    }
}



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cake Pop Shop</title>
    <link rel="icon" type="image/x-icon" href="../assets/images/cake.png">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/add_item.css">
</head>

<body>

    <a href="../logout.php" class="sidebar-link logout-btn">Logout</a>
    <div class="sidebar">
        <h2 class="sidebar-title">Dashboard</h2>
        <ul class="sidebar-list">
            <li class="sidebar-item"><a class="sidebar-link" href="add_item.php">Add Item</a></li>
            <li class="sidebar-item"><a class="sidebar-link" href="view_items.php">View Items</a></li>
            <li class="sidebar-item"><a class="sidebar-link" href="view_orders.php">View Orders</a></li>
        </ul>

        <img src="../assets/images/dash_cake.jpeg" alt="cake" class="dash_img">
    </div>
    <?php echo $alert_message; ?>
    <div class="form-container">
        <form action="add_item.php" method="POST" enctype="multipart/form-data">
            <!-- enctype="multipart/form-data" for file  -->

            <h2 class="form-title">Add a New Cake</h2>
            <div class="form-group">
                <label for="cake_name" class="form-label">Cake Name:</label>
                <input type="text" id="cake_name" name="cake_name" class="form-input" required>
            </div>

            <div class="form-group">
                <label for="flavor" class="form-label">Flavor:</label>
                <input type="text" id="flavor" name="flavor" class="form-input" required>
            </div>

            <div class="form-group">
                <label for="category" class="form-label">Category:</label>
                <select id="category" name="category" class="form-select" required>
                    <option value="" disabled selected>Select a category</option>
                    <option value="wedding">Wedding</option>
                    <option value="one-layer">One-Layer</option>
                    <option value="kids">Kids</option>

                </select>
            </div>

            <div class="form-group">
                <label for="price" class="form-label">Price ($):</label>
                <input type="number" id="price" name="price" class="form-input" step="0.01" required>
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Description:</label>
                <textarea id="description" name="description" class="form-textarea" rows="4" required></textarea>
            </div>

            <div class="form-group">
                <label for="cake_image" class="form-label">Image:</label>
                <input type="file" id="cake_image" name="cake_image" class="form-input-file" accept="image/*" required>
            </div>

            <div class="form-group">
                <button type="submit" name="submit" class="form-submit-btn">Add Cake</button>
            </div>

        </form>
    </div>


    <!-- =====SCRIPT FOR ALERT TIMING ===== -->
    <script>
        // Get the alert element by its ID
        const alertMessage = document.getElementById('alert-message');

        // Check if the element exists on the page
        if (alertMessage) {
            // Set a timer to hide the element after 5000 milliseconds (5 seconds)
            setTimeout(function () {
                alertMessage.style.display = 'none'; // Hides the element
            }, 5000);
        }
    </script>
</body>

</html>