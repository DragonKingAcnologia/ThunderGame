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
      <section id="banner">
        <section id="content">
          <h1>THUNDER GAMES</h1>
          <p id="title">GAME DEVELOPMENT SERVICE FOR EVERYONE</p>
          <p>
            Our video game development company focuses on creating immersive
            <br />
            and engaging experiences that cater to a wide range of gaming
            tastes.
          </p>
          <p>
            We create games that captivate and excite, whether you're into
            action-packed <br />adventures, strategic puzzles, or immersive
            storytelling.
          </p>
          <section id="btnSection">
            <a id="contactBtn" class="btn" href="#contact"><img src="./assets/icons/envelope-solid.svg" alt="Contact Icon" /><span>Contact us</span>
            </a>
            <a id="videoBtn" class="btn" href="https://www.youtube.com/watch?v=MCJasMdJZC8" target="_blank" rel="noopener noreferrer"><img src="./assets/icons/youtube.svg" alt="Video Icon" /><span>Video Link</span>
            </a>
          </section>
        </section>
      </section>
    </section>
    <?php
    require_once "footer.inc";

    ?>
  </div>
</body>


</html>