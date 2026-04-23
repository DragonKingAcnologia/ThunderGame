<?php
require_once 'settings.php';
require_once 'utils.php';
// Set PHP error reporting
ini_set('display_errors', 'Off');
// CONSTANTS
$jobTable = TABLE_JOB;
$refNo = REF_NO;
$position = POSITION;
$posDesc = POS_DESC;
$responsible = RESPONSIBLE;
$requireBasic = REQUIREMENT_BASIC;
$requirePref = REQUIREMENT_PREFER;
$manager = MANAGER;
$salaryMin = SALARY_MIN;
$salaryMax = SALARY_MAX;

// SET UP MYSQL CONNECTION
$conn = new mysqli($host, $user, $pwd, $sql_db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// LOAD CONTENT FROM SERVER
$query = "SELECT * FROM $jobTable";
$stmt = $conn->prepare($query);
if (!$stmt) {
  die("Failed to prepare statement: " . $conn->error);
}

$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
$conn->close();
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

<body id="jobsBody">
  <input type="checkbox" id="toggle-mode" />
  <label for="toggle-mode" class="toggle" id="toggle-dark">
    <img src="./assets/icons/dark-mode.svg" alt="Dark Mode" />
  </label>
  <label for="toggle-mode" class="toggle" id="toggle-light">
    <img src="./assets/icons/light-mode.svg" alt="Light Mode" />
  </label>
  <div id="container">
    <section id="main" class="jobsMain">
      <?php
      require_once "header.inc";
      ?>
      <aside class="aside">
        <h1>About Thundergames Studios</h1>
        <p>
          We are a leading game development studio dedicated to creating
          innovative and immersive gaming experiences. Join us in pushing the
          boundaries of what's possible in the world of gaming!
        </p>
      </aside>
      <?php
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo "<section class='jobsSection'>";
          echo "<h2>Position Description - " . $row[$position] . "</h2>";
          echo "<p><strong>Company’s Position Description Reference Number: </strong>" . $row[$refNo] . "</p>";
          echo "<p><strong>Position Title: </strong>" . $row[$position] . "</p>";
          echo "<p><strong>Brief Description of the Position: </strong>" . $row[$posDesc] . "</p>";
          echo "<p><strong>Salary Range: </strong>" . "$" . $row[$salaryMin] . " - " . "$" . $row[$salaryMax] . "</p>";
          echo "<p><strong>Report to: </strong>" . $row[$manager] . "</p>";
          echo "<h3 class='jobsH3'>Key Responsibilities:</h3>";
          echo "<ul class='jobsUl'>";
          $respon_arr = explode('.', $row[$responsible]);
          foreach ($respon_arr as $respon) {
            echo "<li>" . $respon . "</li>";
          }
          echo "</ul>";
          echo "<h3 class='jobsH3'>Required Qualifications, Skills, Knowledge, and Attributes:</h3>";
          echo "<h4>Essential:</h4>";
          echo "<ul class='jobsUl'>";
          $require_basic_arr = explode('.', $row[$requireBasic]);
          foreach ($require_basic_arr as $require) {
            echo "<li>" . $require . "</li>";
          }
          echo "</ul>";
          echo "<h4>Preferable:</h4>";
          echo "<ul class='jobsUl'>";
          $require_pref_arr = explode('.', $row[$requirePref]);
          foreach ($require_pref_arr as $require) {
            echo "<li>" . $require . "</li>";
          }
          echo "</ul>";
          echo "</section>";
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