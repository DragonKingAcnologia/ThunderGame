<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ThunderGames register</title>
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
        require_once "header.inc";
        ?>
        <section id="banner">
            <section id="login-register">
                <h2 id="tittle">Register</h2>
                <form action="process_register.php" method="post">
                    <label for="new_username">New Username:</label>
                    <input type="text" id="new_username" name="new_username" pattern="^[a-zA-Z0-9_-]{3,16}$" placeholder="Only alphanumeric and dash. 3-16 characters" required /><br /><br />
                    <label for="new_password">New Password:</label>
                    <input type="password" id="new_password" name="new_password" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$" placeholder="At least 1 lowercase, 1 uppercase, 1 digit. Min 8 characters" required /><br /><br />
                    <input type="submit" name="register" value="Register" />
                </form>
                <button onclick="location.href='login.php'">Login</button>
            </section>
        </section>
        <?php
        require_once "footer.inc";
        ?>
    </div>
</body>

</html>