<?php
// Start session with secure and HttpOnly flags
session_set_cookie_params(
    0, // Lifetime (0 for session lifetime)
    '/', // Path for the cookie
    '', // Domain of the cookie
    true, // HTTPS only
    true // HTTP only
);
session_start();
// Set PHP error reporting
ini_set('display_errors', 'Off');
//ini_set('error_log', '/path/to/log/php_error.log'); // Set the appropriate log path
//CHECK IF USER HAS LOGGED IN
$isLoggedIn = $_SESSION['user_logged_in'];
//IF NOT LOGGED IN  -> REDIRECT TO LOGIN PAGE
if ($isLoggedIn == false) {
    header('Location: login.php');
    exit();
}
// USER ROLE NOT ADMIN -> REDICRECT TO Manage page
if ($_SESSION['user_role'] != "admin") {
    header('Location: manage.php');
    exit();
}
?>
<html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>HR Manager Admin Dashboard</title>
    <link rel="icon" type="image/png" href="assets/icons/lightning_icon.jpg" />
    <link rel="stylesheet" type="text/css" href="styles/style.css" />
</head>

<body>
    <input type="checkbox" id="toggle-mode" />
    <label for="toggle-mode" class="toggle" id="toggle-dark">
        <img src="./assets/icons/dark-mode.svg" alt="Dark Mode" />
    </label>
    <label for="toggle-mode" class="toggle" id="toggle-light">
        <img src="./assets/icons/light-mode.svg" alt="Light Mode" />
    </label>
    <div id="container">
        <?php
        include_once 'header.inc';
        ?>
        <section id="main">
            <h2>ADMIN HR DASHBOARD</h2>
            <p>Work in Progress...</p>
        </section>
        <?php
        include_once 'footer.inc';
        ?>
    </div>
</body>

</html>

</html>