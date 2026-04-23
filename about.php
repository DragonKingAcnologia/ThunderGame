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
    require_once "header.inc";
    ?>
    <section id="main">
      <section class="aboutSection">
        <h2>Information</h2>
        <table class="aboutTable">
          <tr>
            <td><strong>Group Name</strong></td>
            <td>Thundergames Studios</td>
          </tr>
          <tr>
            <td><strong>Group ID</strong></td>
            <td>Five Members</td>
          </tr>
          <tr>
            <td><strong>Tutor's Name</strong></td>
            <td>Mr Eric</td>
          </tr>
          <tr>
            <td><strong>Course</strong></td>
            <td>COS10026</td>
          </tr>
        </table>
      </section>
      <section class="aboutSection">
        <table class="aboutTable">
          <caption class="aboutCaption">
            Timetable
          </caption>
          <thead>
            <tr>
              <th>Day</th>
              <th>Time</th>
              <th>Subject</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Monday</td>
              <td>9:00 AM</td>
              <td>Web Development</td>
            </tr>
            <!-- Add more rows as needed -->
          </tbody>
        </table>
        <p id="contactEmail">
          <a href="mailto:group@email.com">Contact us via email</a>
        </p>
      </section>
      <section class="aboutSection">
        <h2>Group Profile</h2>
        <p>Here's some additional information about our group:</p>
        <ul class="profile-images">
          <li>
            <img src="./assets/images/naruto.jpg" alt="Image 1" />
            <p>Khai</p>
          </li>
          <li>
            <img src="./assets/images/sasuke.jpg" alt="Image 2" />
            <p>Khoi</p>
          </li>
          <li>
            <img src="./assets/images/kakashi.jpg" alt="Image 3" />
            <p>Phong</p>
          </li>
          <li>
            <img src="./assets/images/obito.jpg" alt="Image 4" />
            <p>Bao</p>
          </li>
          <li>
            <img src="./assets/images/madara.jpg" alt="Image 5" />
            <p>Long</p>
          </li>
        </ul>
      </section>
    </section>
    <?php
    require_once "footer.inc";
    ?>
  </div>
</body>


</html>