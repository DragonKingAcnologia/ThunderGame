<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Enhancements</title>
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
        <?php require_once "header.inc"; ?>
        <section>
            <section id="enhancements">
                <h1>Enhancements list</h1>
                 <h2>&Login Interface </h2>
                 <p>ThunderGames has implemented a robust script for login, ensuring secure user authentication through
                    session management</P>
                 <P>Tracking login attempts, and preventing brute-force attacks through temporary lockouts.</p>
                 <p>It can save account name, password, user_role</p>
                 <pre>
                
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
require_once 'utils.php';
require_once 'settings.php';
//CONSTANTS
$USERS = 'users';
$USER_NAME = 'user_name';
$USER_ID = 'id';
$USER_PWD = 'pwd';
$USER_ROLE = 'user_role';
// Initialize session variables if not set
if (!isset($_SESSION['user_logged_in'])) {
    $_SESSION['user_logged_in'] = false;
}
if (!isset($_SESSION['login_disabled_until'])) {
    $_SESSION['login_disabled_until'] = 0;
}
if (!isset($_SESSION['login_disabled'])) {
    $_SESSION['login_disabled'] = false;
}
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
}

//SETUP CONNECTION TO DATABASE
$conn = new mysqli($host, $user, $pwd, $sql_db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
//RESET LOGIN DISABLED AFTER 1 MINUTES
if (time() - $_SESSION['login_disabled_until'] >= 0) {
    $_SESSION['login_disabled'] = false;
}
//HANDLE LOGIN REQUEST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login'])) {
        $login_name = $_POST['username'];
        $loginPassword = $_POST['password'];
        $hashedLoginPwd = md5(md5($loginPassword));
        $query = "SELECT * FROM $USERS WHERE $USER_NAME = ?";
        $stmt = $conn->prepare($query);
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        } else {
            $stmt->bind_param("s", $login_name);
            if (!$stmt->bind_param("s", $login_name)) {
                die("Binding parameters failed: " . $stmt->error);
            } else {
                $stmt->execute();
            }
        }
        //GET RESULT
        $result = $stmt->get_result();

        //FETCH PASSWORD AND LOGIN ATTEMPTS AND USER_NAME
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $storedPwd = $row[$USER_PWD];
            $storedUserName = $row[$USER_NAME];
            $storedId = $row[$USER_ID];
            $storedUserRole = $row[$USER_ROLE];
        } else {
            echo "<h3>No User Found</h3>";
        }
        //CLOSE THE STATEMENT
        $stmt->close();

        //--------HANDLE LOGIN LOGIC------//
        //COMPARE PASSWORD
        //IF DIFFERENT -> LOGIN FAILED
        if ($hashedLoginPwd !== $storedPwd) {
            $_SESSION['login_attempts'] += 1;
            //IF more than 3 failed attempts => DISABLE LOGIN FOR 1 minutes 
            //and RESET LOGIN ATTEMPTS ?
            if ($_SESSION['login_attempts'] > 3) {
                $_SESSION['login_disabled_until'] = time() + (1 * 60); //1 minutes
                $_SESSION['login_disabled'] = true;
                //RESET ATTEMPTS
                $_SESSION['login_attempts'] = 0;
            }
            $_SESSION['user_logged_in'] = false;
        }
        //ELSE LOGIN SUCCESS: 
        //HANDLE LOGIN SUCCESS LOGIC
        else {
            //IF LOGIN IS NOT DISABLED
            if ($_SESSION['login_disabled'] == false) {
                //Reset Login Attempts
                $_SESSION['login_attempts'] = 0;
                //Set user login status to success
                $_SESSION['user_logged_in'] = true;
                //INITIALIZED user-name in SESSIONS 
                if (!isset($_SESSION[$USER_NAME])) {
                    $_SESSION[$USER_NAME] = $storedUserName;
                }
                if (!isset($_SESSION[$USER_ID])) {
                    $_SESSION[$USER_ID] = $storedId;
                }
                if (!isset($_SESSION[$USER_ROLE])) {
                    $_SESSION[$USER_ROLE] = $storedUserRole;
                }
            }
        }
        if ($_SESSION['user_logged_in'] == false) {
            if ($_SESSION['login_disabled'] == false) {
                echo "<h3>User Login Failed: " . (4 - $_SESSION['login_attempts']) . "/3 " . "attempts left" . "</h3>";
            } else {
                echo "<h3>Maximum Attempts. Please Wait 1 Minutes.</h3>";
            }
        } else {
            header("Location: manage.php");
            exit();
         }
       }
      }
//CLOSE DATABASE CONNECTION
       $conn->close();
                                 
                 </pre>
                 </br>
                 <h2>&Register Interface</h2>
                 <p>ThunderGames has implemented a script that prioritizes security through password hashing and
                    sanitization</p>
                 <p>Ensuring a user-friendly registration process with clear feedback and error handling.</p>
                 <pre>
                
// Set PHP error reporting
ini_set('display_errors', 'Off');
require_once 'settings.php';
require_once 'utils.php';
$conn = new mysqli($host, $user, $pwd, $sql_db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
//HANDLE REQUEST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['register'])) {
        $user_name = sanitise_input($_POST['new_username']);
        $pwd = sanitise_input($_POST['new_password']);
        $hashed_pwd = md5(md5($pwd));
        $query = "INSERT into `users` (`user_name`, `pwd`) VALUES (?,?)";
        $stmt = $conn->prepare($query);
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        } else {
            $stmt->bind_param("ss", $user_name, $hashed_pwd);
            if (!$stmt->bind_param("ss", $user_name, $hashed_pwd)) {
                die("Binding parameters failed: " . $stmt->error);
            }
            $result = $stmt->execute();
        }
    }
    if ($result == true) {
        echo "<h3>Register Success</h3>";
        //CLOSE STATEMENT AND CONNECTION
        $stmt->close();
        $conn->close();
        header('Location: login.php');
        exit(); // Make sure to call exit or die after the header function
    } else {
        echo "<h3>Register Failed.</h3>";
        echo "<p>Error: </p>" . $conn->error;
    }
}
//CLOSE STATEMENT AND CONNECTION
$stmt->close();
$conn->close();
                
                </pre>
            </section>
        </section>
        <?php require_once "footer.inc"; ?>
    </div>
</body>

</html>