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
//IF NOT LOGGED IN -> REDIRECT TO LOGIN PAGE
if ($isLoggedIn == false) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>HR Manager Dashboard</title>
    <link rel="icon" type="image/png" href="assets/icons/lightning_icon.jpg" />
    <link rel="stylesheet" type="text/css" href="styles/style.css" />
</head>

<body class="manage">
    <input type="checkbox" id="toggle-mode" />
    <label for="toggle-mode" class="toggle" id="toggle-dark">
        <img src="./assets/icons/dark-mode.svg" alt="Dark Mode" />
    </label>
    <label for="toggle-mode" class="toggle" id="toggle-light">
        <img src="./assets/icons/light-mode.svg" alt="Light Mode" />
    </label>
    <div id='container'>
        <?php
        include_once 'header.inc';
        ?>
        <section id="main">
            <h2>HR Manager Dashboard</h2>
            <p>
                <?php
                if ($isLoggedIn == true) {
                    echo "<form method='post'>";
                    echo "<span>Hello, " . "<strong>" . $_SESSION['user_name'] . "</strong>" . "(" . $_SESSION['user_role'] . ")" . ".</span>";
                    echo "<input type='submit' name='logOut' value='Log out'>";
                    echo "</form>";
                    if ($_SESSION['user_role'] == 'admin') {
                        echo "<form method='post'>";
                        echo "<input type='submit' name='enterAdminPage' value='Enter Admin Page'>";
                        echo "</form>";
                    }
                }
                ?>
            </p>
            <!-- Query to list all EOIs -->
            <form method="post">
                <input type="submit" name="listAll" value="List All EOIs">
            </form>

            <!-- Query to list EOIs by job reference -->
            <form method="post">
                <label for="jobRef">Job Reference Number:</label>
                <input type="text" name="jobRef" required>
                <input type="submit" name="listByJobRef" value="List EOIs by Job Reference">
            </form>

            <!-- Query to list EOIs by applicant -->
            <form method="post">
                <label for="name">Name:</label>
                <input type="text" name="name" required>
                <input type="submit" name="listByApplicant" value="List EOIs by Applicant">
            </form>

            <!-- Query to delete EOIs by job reference -->
            <form method="post">
                <label for="jobRef">Job Reference Number:</label>
                <input type="text" name="jobRef" required>
                <input type="submit" name="deleteByJobRef" value="Delete EOIs by Job Reference">
            </form>

            <!-- Query to change the status of an EOI -->
            <form method="post">
                <label for="jobRef">Job Reference Number:</label>
                <input type="text" name="jobRef" required>
                <label for="newStatus">New Status:</label>
                <input type="text" name="newStatus" required>
                <input type="submit" name="changeStatus" value="Change Status">
            </form>

            <!-- Display query results -->
            <?php
            include_once('settings.php');
            include_once('utils.php');
            //CONSTANTS
            $eoiNumber = EOI_NUMBER;
            $tableEoi = TABLE_EOI;
            $jobNo = JOB_NO;
            $firstName = FIRST_NAME;
            $lastName = LAST_NAME;
            $birthdate = BIRTHDATE;
            $gender = GENDER;
            $address = ADDRESS;
            $suburb = SUBURB;
            $state = STATE;
            $postcode = POSTCODE;
            $email = EMAIL;
            $phoneNumber = PHONE_NUMBER;
            $skill = SKILL;
            $otherSkill = OTHER_SKILL;
            $status = STATUS;
            $createAction = CREATE_ACTION;
            $deleteAction = DELETE_ACTION;
            $editAction = EDIT_ACTION;
            $selectAction = SELECT_ACTION;
            $newStatus = NEW_STATUS;
            $finalStatus = FINAL_STATUS;
            $currentStatus = CURRENT_STATUS;
            //SETUP DATABASE CONNECTION
            $conn = new mysqli($host, $user, $pwd, $sql_db);
            // HANDLE CONNECT ERROR
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
            //HANDLE REQUEST
            if ($_SERVER["REQUEST_METHOD"] === "POST") {
                $action = null;

                switch (true) {
                    case isset($_POST['listAll']):
                        $query = "SELECT * FROM $tableEoi";
                        $action = $selectAction;
                        $result = execute_query($query, $action);
                        break;

                    case isset($_POST["listByJobRef"]):
                        $searchStr = sanitise_input($_POST['jobRef']) . "%";
                        $query = "SELECT * FROM $tableEoi WHERE $jobNo LIKE ?";
                        $action = $selectAction;
                        $result = execute_query($query, $action, [$searchStr]);
                        break;

                    case isset($_POST['deleteByJobRef']):
                        $searchStr = sanitise_input($_POST['jobRef']);
                        $query = "DELETE FROM $tableEoi WHERE $jobNo = ?";
                        $action = $deleteAction;
                        $result = execute_query($query, $action, [$searchStr]);
                        break;

                    case isset($_POST['listByApplicant']):
                        $searchStr = sanitise_input($_POST['name']) . "%";
                        $query = "SELECT * FROM $tableEoi WHERE $firstName LIKE ? OR $lastName LIKE ? OR CONCAT($firstName, ' ', $lastName) LIKE ? ";
                        $action = $selectAction;
                        $result = execute_query($query, $action, [$searchStr, $searchStr, $searchStr]);
                        break;

                    case isset($_POST['changeStatus']):
                        $searchStr = sanitise_input($_POST['jobRef']);
                        $statusStr = sanitise_input($_POST['newStatus']);
                        if ($statusStr === $newStatus || $statusStr === $currentStatus || $statusStr === $finalStatus) {
                            $query = "UPDATE $tableEoi SET $status = ? WHERE $jobNo = ?";
                            $action = $editAction;
                            $result = execute_query($query, $action, [$statusStr, $searchStr]);
                        } else {
                            echo "<p>Update Failed! Wrong Status (new/current/final only)</p>";
                        }
                        break;
                        //HANDLE LOG OUT
                    case isset($_POST['logOut']):
                        // Unset all session variables
                        $_SESSION = [];
                        // Destroy the session
                        session_destroy();
                        header("Location: login.php");
                        exit();
                        break;
                        //HANDLE GO TO ADMIN PAGE
                    case isset($_POST['enterAdminPage']):
                        header("Location: admin_manage.php");
                        exit();
                        break;
                    default:
                        // Handle the default case
                        break;
                }
            }

            //DISPLAY RESULTS
            if (isset($result)) {
                switch ($action) {
                    case $deleteAction:
                        echo ($result > 0) ? "<p>Deleted Job Reference No: $searchStr Succeed!</p>" : "<p>Deleted Job Reference No: $searchStr Failed!</p>";
                        break;
                    case $selectAction:
                        echo "<h3>Query Results:</h3>";
                        echo "<table border='1'>";
                        echo "<tr>\n"
                            . "<th>EOI Number</th>"
                            . "<th>Job Reference Number</th>"
                            . "<th>First Name</th>"
                            . "<th>Last Name</th>"
                            . "<th>Birth Date</th>"
                            . "<th>Gender</th>"
                            . "<th>Address</th>"
                            . "<th>Surburb</th>"
                            . "<th>State</th>"
                            . "<th>Post Code</th>"
                            . "<th>Email</th>"
                            . "<th>Phone Number</th>"
                            . "<th>Skills</th>"
                            . "<th>Other Skills</th>"
                            . "<th>Status</th>"
                            . "</tr>";
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row[$eoiNumber] . "</td>";
                            echo "<td>" . $row[$jobNo] . "</td>";
                            echo "<td>" . $row[$firstName] . "</td>";
                            echo "<td>" . $row[$lastName] . "</td>";
                            echo "<td>" . $row[$birthdate] . "</td>";
                            echo "<td>" . $row[$gender] . "</td>";
                            echo "<td>" . $row[$address] . "</td>";
                            echo "<td>" . $row[$suburb] . "</td>";
                            echo "<td>" . $row[$state] . "</td>";
                            echo "<td>" . $row[$postcode] . "</td>";
                            echo "<td>" . $row[$email] . "</td>";
                            echo "<td>" . $row[$phoneNumber] . "</td>";
                            echo "<td>" . $row[$skill] . "</td>";
                            echo "<td>" . $row[$otherSkill] . "</td>";
                            echo "<td>" . $row[$status] . "</td>";
                            echo "</tr>";
                        }
                        echo "</table>";
                        break;
                    case $editAction:
                        echo ($result != 0) ? "<p>Update Job Reference No: $searchStr Status Succeed!</p>" : "<p>Update Job Reference No: $searchStr Status Failed!</p>";
                        break;
                    default:
                        echo "<p>No records found or Database connection failure</p>";
                        break;
                }
            }

            $conn->close();

            //HELPER FUNCTION
            function execute_query($query, $action, $params = array())
            {
                global $conn;
                global $deleteAction;
                global $selectAction;
                global $editAction;
                $stmt = $conn->prepare($query);
                $paramCount = count($params);
                $paramTypes = str_repeat('s', $paramCount); // Assuming all parameters are strings
                if ($paramCount > 0) {
                    // Dynamically bind parameters based on the count of provided parameters
                    $bindParams = array();
                    $bindParams[] = &$paramTypes;
                    foreach ($params as $key => $value) {
                        $bindParams[] = &$params[$key];
                    }
                    call_user_func_array(array($stmt, 'bind_param'), $bindParams);
                }
                if (!$stmt) {
                    echo "Statement preparation error: " . $conn->error;
                    return false;
                } else {
                    switch ($action) {
                        case $deleteAction:
                            $stmt->execute();
                            $result = $stmt->affected_rows;
                            break;
                        case $selectAction:
                            $stmt->execute();
                            $result = $stmt->get_result();
                            break;
                        case $editAction:
                            $stmt->execute();
                            $result = $stmt->affected_rows;
                            break;
                        default:
                            $result = null;
                            break;
                    }
                    $stmt->close();
                    return $result;
                }
            }
            ?>

        </section>
        <?php
        require_once "footer.inc";
        ?>
    </div>
</body>

</html>