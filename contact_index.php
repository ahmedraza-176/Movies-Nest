<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact — MovieNest</title>
    <link rel="stylesheet" href="contact_style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  </head>
  <style>
    body{
        background-color: black;
        font-family: "Poppins", sans-serif;
    }
  </style>
  <body>
      <?php include('header.php'); ?>
    <div class="container">
      <div class="overlay"></div>
      <div class="content">
        <h1>Contact MovieNest</h1>
        <div class="dots">———</div>
        <p>
          Need help with a booking or have a question about a movie listing? Our
          support team is here to help. Reach out using any of the options
          below and we'll get back to you as soon as possible.
        </p>
      </div>
    </div>

    <div class="card-contanier">
      <div class="card" style="background-color: black; color: white;">
        <i class="fa-solid fa-location-dot"></i>
        <h3>Visit Us</h3>
        <p>MovieNest HQ<br/>5th Floor, Cinema Plaza<br/>Karachi, Pakistan</p>
      </div>

      <div class="card" style="background-color: black; color: white;">
        <i class="fa-solid fa-phone" ></i>
        <h3>Call Us</h3>
        <p>+92 21 5555 1234<br/><small>Mon–Fri, 9:00 — 18:00</small></p>
      </div>

      <div class="card" style="background-color: black; color: white;">
        <i class="fa-regular fa-envelope"></i>
        <h3>Email</h3>
        <p><a href="mailto:support@movienest.example">support@movienest.example</a></p>
      </div>

      <div class="card" style="background-color: black; color: white;">
        <i class="fa-brands fa-facebook"></i>
        <h3>Social</h3>
        <p>
          <a href="https://facebook.com/movienest" target="_blank">facebook.com/movienest</a><br/>
          <a href="https://instagram.com/movienest" target="_blank">@movienest</a>
        </p>
      </div>
    </div>


  </body>
</html>
