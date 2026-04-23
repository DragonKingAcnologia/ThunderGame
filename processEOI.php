<?php
// Set PHP error reporting
ini_set('display_errors', 'Off');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ThunderGames</title>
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
        if (!isset($_SERVER['HTTP_REFERER']) || !strpos($_SERVER['HTTP_REFERER'], '.php')) {
            // Redirect the user to another PHP file
            header("Location: apply.php");
            exit(); // Terminate the current script to prevent further execution
        }
        require_once("header.inc");
        require_once("settings.php");
        require_once("utils.php");
        $conn = @mysqli_connect($host, $user, $pwd, $sql_db);
        if (!$conn) {
            echo "<p>Database connection failure</p>";
        } else {
            $errors = array();
            $requiredFields = ["jobNo", "firstName", "lastName", "birthdate", "gender", "address", "suburb", "state", "postcode", "email", "phoneNumber", "skill"];
            foreach ($requiredFields as $field) {
                if (empty($_POST[$field])) {
                    $errors[$field] = ucfirst($field) . ' is required.';
                }
            }

            if (!empty($_POST['jobNo']) && !preg_match('/^[A-Za-z0-9]{5}$/', $_POST['jobNo'])) {
                $errors['jobNo'] = 'Job number must contain exactly 5 alphanumeric characters.';
            }

            $maxNameLength = 20;
            if (!empty($_POST['firstName']) && strlen($_POST['firstName']) > $maxNameLength) {
                $errors['firstName'] = 'First name cannot exceed ' . $maxNameLength . ' characters.';
            }

            if (!empty($_POST['lastName']) && strlen($_POST['lastName']) > $maxNameLength) {
                $errors['lastName'] = 'Last name cannot exceed ' . $maxNameLength . ' characters.';
            }

            if (!empty($_POST['birthdate'])) {
                $birthdatePattern = '/(0[1-9]|[12][0-9]|3[01])\/(0[1-9]|1[0-2])\/(\d{4})/';
                if (!preg_match($birthdatePattern, $_POST['birthdate'])) {
                    $errors['birthdate'] = 'Invalid birthdate format. Please use dd/mm/yyyy.';
                }
            }

            $maxAddressLength = 40;
            if (!empty($_POST['address']) && strlen($_POST['address']) > $maxAddressLength) {
                $errors['address'] = 'Address cannot exceed ' . $maxAddressLength . ' characters.';
            }

            if (!empty($_POST['suburb']) && strlen($_POST['suburb']) > $maxAddressLength) {
                $errors['suburb'] = 'Suburb cannot exceed ' . $maxAddressLength . ' characters.';
            }

            $validStates = ['VIC', 'NSW', 'QLD', 'NT', 'WA', 'SA', 'TAS', 'ACT'];
            if (!in_array($_POST['state'], $validStates)) {
                $errors['state'] = 'Invalid state.';
            }

            if (!empty($_POST['postcode']) && !preg_match('/^\d{4}$/', $_POST['postcode'])) {
                $errors['postcode'] = 'Postcode must contain exactly 4 digits.';
            }

            if (!empty($_POST['email'])) {
                $emailPattern = '/^[a-zA-Z0-9]+@[a-zA-Z0-9]+\.[a-zA-Z]{2,}$/';
                if (!preg_match($emailPattern, $_POST['email'])) {
                    $errors['email'] = 'Invalid email format.';
                }
            }

            if (!empty($_POST['phoneNumber'])) {
                if (!preg_match('/^[0-9]{8,12}$/', $_POST['phoneNumber'])) {
                    $errors['phoneNumber'] = 'Phone number must contain 8 to 12 digits.';
                }
            }

            if (count($errors) > 0) {
                echo '<section>';
                foreach ($errors as $error) {
                    echo '<p class="error">' . $error . '</p>';
                }
                echo '<button onclick="window.location.href=\'apply.php\'">Return apply page</button>';
                echo '</section>';
            } else {
                $jobNo = sanitise_input($_POST["jobNo"]);
                $firstName = sanitise_input($_POST["firstName"]);
                $lastName = sanitise_input($_POST["lastName"]);
                $birthdate = sanitise_input($_POST["birthdate"]);
                $gender = sanitise_input($_POST["gender"]);
                $address = sanitise_input($_POST["address"]);
                $suburb = sanitise_input($_POST["suburb"]);
                $state = sanitise_input($_POST["state"]);
                $postcode = sanitise_input($_POST["postcode"]);
                $email = sanitise_input($_POST["email"]);
                $phoneNumber = sanitise_input($_POST["phoneNumber"]);
                $skill = sanitise_input(implode(', ', $_POST["skill"]));
                $otherSkill = sanitise_input($_POST["otherSkill"]);
                $sql_table = "eoi";
                $query = "insert into $sql_table (jobNo, 
                                        firstName, 
                                        lastName, 
                                        birthdate, 
                                        gender, 
                                        address, 
                                        suburb, 
                                        state, 
                                        postcode, 
                                        email, 
                                        phoneNumber,
                                        skill,
                                        otherSkill
                                        ) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($conn, $query);
                if (!$stmt) {
                    echo "<p class=\"wrong\">Error preparing the statement</p>";
                } else {
                    mysqli_stmt_bind_param(
                        $stmt,
                        "sssssssssssss",
                        $jobNo,
                        $firstName,
                        $lastName,
                        $birthdate,
                        $gender,
                        $address,
                        $suburb,
                        $state,
                        $postcode,
                        $email,
                        $phoneNumber,
                        $skill,
                        $otherSkill
                    );
                    $result = mysqli_stmt_execute($stmt);
                    if (!$result) {
                        echo "<p class=\"wrong\">Something is wrong with ", $query, "</p>";
                        echo '<button onclick="window.location.href=\'apply.php\'">Return apply page</button>';
                    } else {
                        echo "<p class=\"ok\">Succesfully added New record</p>";
                        echo '<button onclick="window.location.href=\'apply.php\'">Return apply page</button>';
                    }
                    mysqli_stmt_close($stmt);
                    mysqli_close($conn);
                }
            }
        }
        require_once("footer.inc");
        ?>