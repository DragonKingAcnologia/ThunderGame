<?php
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
