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
    require_once("header.inc");
    ?>
    <section id="main">
      <section id="apply">
        <form id="apply-form" action="processEOI.php" method="post">
          <h3>Application Form</h3>
          <fieldset>
            <legend>Personal Information</legend>
            <p>
              <label for="jobNo">Job reference number</label>
              <input type="text" name="jobNo" id="jobNo" pattern="[A-Za-z0-9]{5}" title="Enter exactly 5 alphanumeric characters" required />
            </p>

            <p>
              <label for="firstName">First Name</label>
              <input type="text" name="firstName" id="firstName" pattern="[A-Za-z]{0,20}" title="Enter to a max of 20 alpha characters" required />
              <label for="lastName">Last Name</label>
              <input type="text" name="lastName" id="lastName" pattern="[A-Za-z]{0,20}" title="Enter to a max of 20 alpha characters" required />
            </p>

            <p>
              <label for="birthdate">Date of Birth</label>
              <input type="text" name="birthdate" id="birthdate" placeholder="dd/mm/yyyy" pattern="(0[1-9]|[12][0-9]|3[01])/(0[1-9]|1[0-2])/(\d{4})" title="Enter in the correct date format dd/mm/yyyy" required />
            </p>
          </fieldset>
          <fieldset>
            <legend>Gender</legend>
            <p>
              <input type="radio" id="male" name="gender" value="male" required />
              <label for="male">Male</label>
              <input type="radio" id="female" name="gender" value="female" />
              <label for="female">Female</label>
              <input type="radio" id="othergender" name="gender" value="other" />
              <label for="othergender">Other</label>
            </p>
          </fieldset>

          <fieldset>
            <legend>Location Information</legend>
            <p>
              <label for="address">Street Address: </label>
              <input type="text" name="address" id="address" maxlength="40" pattern="^[0-9A-Za-z\s\.,#'-]+$" required />
            </p>
            <p>
              <label for="suburb">Suburb/Town: </label>
              <input type="text" name="suburb" id="suburb" maxlength="40" pattern="^[a-zA-Z]+$" required />
            </p>
            <p>
              <label for="state">State: </label>
              <select name="state" id="state" required>
                <option value="">Please Select</option>
                <option value="VIC">Victoria</option>
                <option value="NSW">New South Wales</option>
                <option value="QLD">Queensland</option>
                <option value="NT">Northern Territory</option>
                <option value="WA">Western Australia</option>
                <option value="SA">South Australia</option>
                <option value="TAS">Tasmania</option>
                <option value="ACT">Australia Capital Territory</option>
              </select>
            </p>
            <p>
              <label for="postcode">Postcode</label>
              <input type="text" name="postcode" id="postcode" pattern="^\d{4}$" required />
            </p>
          </fieldset>
          <fieldset>
            <legend>Contact Information</legend>
            <p>
              <label for="email">Email address: </label>
              <input type="text" name="email" id="email" pattern="^[a-zA-Z0-9]+@[a-zA-Z0-9]+\.[a-zA-Z]{2,}$" required />
            </p>
            <p>
              <label for="phoneNumber">Phone number: </label>
              <input type="tel" name="phoneNumber" id="phoneNumber" pattern="^[0-9 ]{8,12}$" required />
            </p>
          </fieldset>
          <fieldset>
            <legend>Skills</legend>
            <div>
              <p>
                <label for="html">HTML</label>
                <input type="checkbox" name="skill[]" value="html" id="html" />
                <label for="css">CSS</label>
                <input type="checkbox" name="skill[]" value="css" id="css" />
                <label for="javascript">JavaScript</label>
                <input type="checkbox" name="skill[]" value="javascript" id="javascript" />
                <label for="mysql">MySQL</label>
                <input type="checkbox" name="skill[]" value="mysql" id="mysql" />
                <label for="php">PHP</label>
                <input type="checkbox" name="skill[]" value="php" id="php" />
              </p>
              <p>
                <label for="otherSkill">Other Skills</label>
                <textarea name="otherSkill" id="other" cols="40" rows="2" placeholder="Type your other skills"></textarea>
              </p>
            </div>
          </fieldset>
          <input type="reset" value="Reset" class="formBtn" id="resetBtn" />
          <input type="submit" value="Submit" class="formBtn" id="submitBtn" />
        </form>
      </section>
    </section>
    <?php
    require_once "footer.inc";
    ?>
  </div>
</body>


</html>