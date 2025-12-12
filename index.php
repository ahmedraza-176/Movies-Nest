<?php
include('connect.php');

if (!isset($_SESSION['uid'])) {
  echo "<script> window.location.href='login.php'; </script>";
  exit;
}

// Get default movie id if provided (we'll still use JS switching)
$movie_id = isset($_GET['movie_id']) ? intval($_GET['movie_id']) : 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MovieNest</title>
  <link rel="stylesheet" href="assets/css/style.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
 
</head>
<style>
  body {
    background-color: black;
    font-family: "Poppins", sans-serif;
  }
</style>

<body>
  <?php include('header.php'); ?>
  <section id="carousel-imgs-section">
    <?php

    if ($movie_id > 0) {
      $sql_main = "SELECT movies.*, category.cat_name
                     FROM movies
                     INNER JOIN category ON movies.cat_id = category.cat_id
                     WHERE movies.movie_id = $movie_id
                     LIMIT 1";
    } else {
      $sql_main = "SELECT movies.*, category.cat_name
                     FROM movies
                     INNER JOIN category ON movies.cat_id = category.cat_id
                     ORDER BY movies.movie_id ASC
                     LIMIT 1";
    }
    $res_main = mysqli_query($con, $sql_main);
    $mainMovie = mysqli_fetch_assoc($res_main);

    $heroSrc = ($mainMovie && !empty($mainMovie['movie_main_image'])) ? "uploads/" . $mainMovie['movie_main_image'] : "null";
    ?>


    <img id="heroImage" class="carousel-imgs-main" src="<?= htmlspecialchars($heroSrc) ?>" alt="Main movie image">


    <section class="sec-one" style="margin-top: -570px;">
      <div class="flex flex-col justify-between h-full pt-25 pl-4">
        <?php if ($mainMovie): ?>
          <div class="main_card flex flex-col w-2/5 capitalize sec-one-text">
            <div class="flex gap-2 pb-1">
              <span class="text-lg"><i class="bi bi-star-fill text-yellow-300"></i></span>
              <h4 class="text-lg"><?= htmlspecialchars($mainMovie['movie_rating']) ?></h4>
            </div>
            <div class="pb-2">
              <h1 class="text-5xl"><?= htmlspecialchars($mainMovie['movie_title']) ?></h1>
              <div class="flex gap-4 text-lg">
                <h2><?= htmlspecialchars($mainMovie['cat_name']) ?></h2>
                <h2><?= htmlspecialchars($mainMovie['movie_duration']) ?></h2>
              </div>
            </div>
            <div class="text-sm pb-4">
              <p><?= nl2br(htmlspecialchars($mainMovie['movie_description'])) ?></p>
            </div>
            <div class="flex gap-4 main_btn_hero text-sm">
              <button id="bookNowBtn">book now</button>
              <?php if (!empty($mainMovie['movie_trailer'])): ?>
                <a href="uploads/<?= htmlspecialchars($mainMovie['movie_trailer']) ?>"
                  target="_blank"><button>Trailer</button></a>
              <?php endif; ?>
              <div class="plus_main"><i class="bi bi-plus text-3xl"></i></div>
            </div>
          </div>
        <?php else: ?>
          <p>No movies found.</p>
        <?php endif; ?>
      </div>

      <div class="sect-two pt-5 pl-4">
        <div class="flex justify-between w-full items-center pb-3">
          <div>
            <h1 class="capitalize text-lg pb-2">now showing</h1>
          </div>
          <div class="flex gap-4 pr-4">
            <i class="bi bi-arrow-left"></i>
            <i class="bi bi-arrow-right"></i>
          </div>
        </div>

        <!-- THUMBNAILS ROW -->
              <div class="flex gap-4 pb-10 main_img_box_container" id="thumbnailsRow">
          <?php
          $sql = "SELECT movies.*, category.cat_name
                  FROM movies
                  INNER JOIN category ON movies.cat_id = category.cat_id
                  ORDER BY movies.movie_id DESC";
          $res = mysqli_query($con, $sql);
          if ($res && mysqli_num_rows($res) > 0) {
            while ($row = mysqli_fetch_assoc($res)) {

              $thumb = !empty($row['movie_thumbnail_image']) ? "uploads/" . $row['movie_thumbnail_image'] : "assets/images/default-thumb.jpg";
              $main = !empty($row['movie_main_image']) ? "uploads/" . $row['movie_main_image'] : $thumb;
              ?>
              <div class="main_img_box thumbnail" data-id="<?= htmlspecialchars($row['movie_id']) ?>" data-main="<?= htmlspecialchars($main) ?>"
                data-title="<?= htmlspecialchars($row['movie_title']) ?>"
                data-desc="<?= htmlspecialchars($row['movie_description']) ?>">
                <img src="<?= htmlspecialchars($thumb) ?>" alt="<?= htmlspecialchars($row['movie_title']) ?>">
              </div>
              <?php
            }
          } else {
            echo "<div>No thumbnails</div>";
          }
          ?>
        </div>
      </div>
    </section>
  </section>


  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const hero = document.getElementById('heroImage');
      const thumbs = document.querySelectorAll('.thumbnail');

      let selectedMovieId = <?= isset($mainMovie['movie_id']) ? intval($mainMovie['movie_id']) : 0 ?>;


      const bookBtn = document.getElementById('bookNowBtn');
      if (bookBtn) {
        bookBtn.addEventListener('click', function () {
          if (!selectedMovieId) {
            alert('No movie selected');
            return;
          }

          window.location.href = 'booking.php?movie_id=' + selectedMovieId;
        });
      }

      if (!hero) {
        console.error('Hero image element not found.');
        return;
      }

      if (!thumbs.length) {
        console.warn('No thumbnails found.');
      }

      thumbs.forEach(t => {
        t.addEventListener('click', function () {

          if (this.dataset.id) selectedMovieId = this.dataset.id;

          const main = this.dataset.main;
          if (!main) {
            console.warn('Thumbnail has no data-main attribute:', this);
            return;
          }


          hero.style.opacity = '0';
          setTimeout(() => {
            hero.src = main;
            hero.style.opacity = '1';
          }, 150);

          const titleEl = document.querySelector('.main_card h1');
          const descEl = document.querySelector('.main_card p');
          if (titleEl && this.dataset.title) titleEl.textContent = this.dataset.title;
          if (descEl && this.dataset.desc) descEl.textContent = this.dataset.desc;
        });
      });
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/flowbite@2/dist/flowbite.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/gsap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/ScrollTrigger.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/Draggable.min.js"></script>
  <script src="assets/js/gsap-animation.js"></script>
  <script src="navbar.js"></script>
</body>

</html>