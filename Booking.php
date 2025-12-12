<?php include('connect.php');

if (!isset($_SESSION['uid'])) {
  echo "<script> window.location.href='login.php'; </script>";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_submit'])) {
  $users_id = isset($_SESSION['uid']) ? intval($_SESSION['uid']) : 0;
  $theater_id = intval($_POST['theater_id'] ?? 0);
  $booking_date = mysqli_real_escape_string($con, $_POST['booking_date'] ?? '');
  $person_count = intval($_POST['person'] ?? 1);

  if ($users_id && $theater_id && $booking_date) {

    $createSql = "CREATE TABLE IF NOT EXISTS booking (
      booking_id INT AUTO_INCREMENT PRIMARY KEY,
      theater_id INT NOT NULL,
      booking_date DATE NOT NULL,
      person INT DEFAULT 1,
      users_id INT NOT NULL,
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
      INDEX (theater_id),
      INDEX (users_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    mysqli_query($con, $createSql);

    $stmt = mysqli_prepare($con, "INSERT INTO booking (theater_id, booking_date, person, users_id) VALUES (?, ?, ?, ?)");
    if ($stmt) {
      mysqli_stmt_bind_param($stmt, 'isii', $theater_id, $booking_date, $person_count, $users_id);
      if (mysqli_stmt_execute($stmt)) {

        $booking_id = mysqli_insert_id($con);
        header('Location: ticket.php?booking_id=' . intval($booking_id));
        exit;
      } else {
        $err = 'Booking failed: ' . mysqli_error($con);
      }
      mysqli_stmt_close($stmt);
    } else {
      $err = 'Prepare failed: ' . mysqli_error($con);
    }
  } else {
    $err = 'Please provide movie, date and login.';
  }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['review_submit'])) {
  $users_id = isset($_SESSION['uid']) ? intval($_SESSION['uid']) : 0;
  $movie_id_post = intval($_POST['movie_id'] ?? $movie_id);
  $rating = intval($_POST['rating'] ?? 0);
  $comment = mysqli_real_escape_string($con, trim($_POST['comment'] ?? ''));

  if ($movie_id_post && $users_id) {

    $createReviews = "CREATE TABLE IF NOT EXISTS reviews (
      review_id INT AUTO_INCREMENT PRIMARY KEY,
      users_id INT NOT NULL,
      movie_id INT NOT NULL,
      rating TINYINT,
      comment TEXT,
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
      INDEX (users_id),
      INDEX (movie_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    mysqli_query($con, $createReviews);

    $stmt = mysqli_prepare($con, "INSERT INTO reviews (users_id, movie_id, rating, comment) VALUES (?, ?, ?, ?)");
    if ($stmt) {
      mysqli_stmt_bind_param($stmt, 'iiis', $users_id, $movie_id_post, $rating, $comment);
      if (mysqli_stmt_execute($stmt)) {
        $msg = 'Review added';
        header('Location: booking.php?movie_id=' . intval($movie_id_post) . '&msg=' . urlencode($msg));
        exit;
      } else {
        $err2 = 'Review save failed: ' . mysqli_error($con);
      }
      mysqli_stmt_close($stmt);
    } else {
      $err2 = 'Prepare failed: ' . mysqli_error($con);
    }
  } else {
    $err2 = 'Please login to submit a review.';
  }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <!-- link to css Start -->
  <link rel="stylesheet" href="style_theater.css">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <!-- link to css End -->
  <!-- font-awesome link Start -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <!-- font-awesome link End -->
  <!-- google fonts link start-->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.css" rel="stylesheet" />
  <!-- google font end -->
</head>

<body>
  <?php include('header.php'); ?>

  <section class="movie-section">
    <?php

    $movie_id = isset($_GET['movie_id']) ? intval($_GET['movie_id']) : 0;

    if ($movie_id <= 0) {
      echo '<p style="color:white; padding:20px;">No movie selected for booking.</p>';
    } else {
      // fetch movie details
      $mSql = "SELECT movies.*, category.cat_name FROM movies LEFT JOIN category ON movies.cat_id = category.cat_id WHERE movies.movie_id = $movie_id LIMIT 1";
      $mRes = mysqli_query($con, $mSql);
      $movie = mysqli_fetch_assoc($mRes);

      $poster = 'assets/images/default-thumbnail.jpg';
      if (!empty($movie['movie_main_image'])) {
        $poster = (stripos($movie['movie_main_image'], 'http') === 0 || strpos($movie['movie_main_image'], '/') === 0) ? $movie['movie_main_image'] : 'uploads/' . $movie['movie_main_image'];
      }
      ?>
      <div class="left-side">
        <img src="<?= htmlspecialchars($poster) ?>" alt="Movie Poster" class="poster">
        <h2 style="color:white" class="text-2xl"><?= htmlspecialchars($movie['movie_title'] ?? '') ?></h2>
        <p style="color:white"><?= nl2br(htmlspecialchars($movie['movie_description'] ?? '')) ?></p>

        <div class="movie-meta" style="color:white; margin-top:12px;">
          <p><strong>Release:</strong> <?= htmlspecialchars($movie['movie_relesedate'] ?? $movie['movie_release_date'] ?? 'N/A') ?></p>
          <p><strong>Language:</strong> <?= htmlspecialchars($movie['movie_language'] ?? $movie['language'] ?? 'N/A') ?></p>
          <p><strong>Duration:</strong> <?= htmlspecialchars($movie['movie_duration'] ?? $movie['duration'] ?? 'N/A') ?></p>
        </div>
      </div>

      <div class="right-side">
        <?php

        $sSql = "SELECT * FROM theater_schedule WHERE movie_id = $movie_id";
        $sRes = mysqli_query($con, $sSql);

        $grouped = [];
        if ($sRes && mysqli_num_rows($sRes) > 0) {
          while ($row = mysqli_fetch_assoc($sRes)) {
            for ($i = 1; $i <= 4; $i++) {
              $dayCol = $i === 1 ? 'show_day' : 'show_day_' . $i;
              $timeCol = $i === 1 ? 'show_time' : 'show_time_' . $i;

              $dayVal = isset($row[$dayCol]) ? trim($row[$dayCol]) : '';
              $timeVal = isset($row[$timeCol]) ? trim($row[$timeCol]) : '';

              if ($dayVal !== '') {
                if (!isset($grouped[$dayVal])) $grouped[$dayVal] = [];
                $grouped[$dayVal][] = ($timeVal !== '' ? $timeVal : 'TBD');
              }
            }
          }
        }
        ?>

        <div class="dates-row flex justify-start gap-4">
          <?php
          if (!empty($grouped)) {
              foreach ($grouped as $day => $times) {
                  echo '<div class="date-box">';
                  echo '<button class="main_btn">' . htmlspecialchars($day) . '</button>';
                  echo '</div>';
              }
          } else {
              echo '<div class="date-box"><button class="main_btn">No dates</button></div>';
          }
          ?>
        </div>

        <div class="time-slots flex gap-4">
          <?php
          if (!empty($grouped)) {

              foreach ($grouped as $day => $times) {
                  echo '<div class="slot-day-group"><h4 style="color:white; margin-bottom:6px;">' . htmlspecialchars($day) . '</h4>';
                  echo '<div class="slot-list flex gap-2">';
                  foreach ($times as $t) {
                      echo '<div class="slot-line"><button class="slot">' . htmlspecialchars($t) . '</button></div>';
                  }
                  echo '</div></div>';
              }
          } else {
              echo '<div class="slot-line"><span class="slot">No showtimes</span></div>';
          }
          ?>
        </div>
        <!-- Booking form -->
        <div class="booking-form" style="margin-top:20px; padding:16px; background:#111; color:white; border-radius:8px;">
          <h3 style="margin-bottom:8px;">Book Tickets</h3>
          <?php if (!empty($err)) echo '<div style="color:#f88;margin-bottom:8px;">' . htmlspecialchars($err) . '</div>'; ?>
          <form method="post" action="booking.php?movie_id=<?= $movie_id ?>">
            <div style="margin-bottom:8px;">
              <label style="display:block; font-weight:600;">Movie</label>
              <select name="movie_id" id="movie_id" style="width:100%; padding:8px; background:#1a1a1a; color:white; border:1px solid #333; border-radius: 9px;">
                <?php

                $mList = mysqli_query($con, "SELECT movie_id, movie_title FROM movies ORDER BY movie_title ASC");
                if ($mList && mysqli_num_rows($mList) > 0) {
                  while ($mv = mysqli_fetch_assoc($mList)) {
                    $sel = ($mv['movie_id'] == $movie_id) ? 'selected' : '';
                    echo '<option value="' . intval($mv['movie_id']) . '" ' . $sel . '>' . htmlspecialchars($mv['movie_title']) . '</option>';
                  }
                }
                ?>
              </select>
            </div>

            <div style="margin-bottom:8px;">
              <label style="display:block; font-weight:600;">Date</label>
              <input type="date" name="booking_date" required style="width:100%; padding:8px; background:#1a1a1a; color:white; border:1px solid #333; border-radius: 9px;" />
            </div>

            <div style="margin-bottom:8px;">
              <label style="display:block; font-weight:600;">Show (select date & time)</label>
              <select name="theater_id" id="theater_id" style="width:100%; padding:8px; background:#1a1a1a; color:white; border:1px solid #333; border-radius: 9px;">
                <?php

                $sOptSql = "SELECT * FROM theater_schedule WHERE movie_id = $movie_id";
                $sOptRes = mysqli_query($con, $sOptSql);
                $optCount = 0;
                if ($sOptRes && mysqli_num_rows($sOptRes) > 0) {
                  while ($r = mysqli_fetch_assoc($sOptRes)) {
                    $theaterIdVal = intval($r['theater_id'] ?? $r['id'] ?? 0);
                    for ($i=1; $i<=4; $i++) {
                      $dayCol = $i===1 ? 'show_day' : 'show_day_' . $i;
                      $timeCol = $i===1 ? 'show_time' : 'show_time_' . $i;
                      $dayVal = trim($r[$dayCol] ?? '');
                      $timeVal = trim($r[$timeCol] ?? '');
                      if ($dayVal !== '') {
                        $label = htmlspecialchars($dayVal . ' - ' . ($timeVal !== '' ? $timeVal : 'TBD'));
                        echo '<option value="' . $theaterIdVal . '" data-day="' . htmlspecialchars($dayVal) . '" data-time="' . htmlspecialchars($timeVal) . '">' . $label . '</option>';
                        $optCount++;
                      }
                    }
                  }
                }
                if ($optCount === 0) {
                  echo '<option value="">No showtimes</option>';
                }
                ?>
              </select>
            </div>

            <div style="margin-bottom:8px;">
              <label style="display:block; font-weight:600;">Persons</label>
              <input type="number" name="person" min="1" value="1" required style="width:100%; padding:8px; background:#1a1a1a; color:white; border:1px solid #333; border-radius: 9px;" />
            </div>

            <div>
              <button type="submit" name="book_submit" style="background:#ff2f2f; color:white; padding:10px 16px; border:none; border-radius:6px;">Confirm Booking</button>
            </div>
          </form>

        </div>


        <!-- Reviews section -->
        <div class="reviews-section" style="margin-top:20px; padding:16px; background:#0b0b0b; color:white; border-radius:8px;">
          <h3 style="margin-bottom:8px;">Reviews</h3>
          <?php if (!empty($err2)) echo '<div style="color:#f88;margin-bottom:8px;">' . htmlspecialchars($err2) . '</div>'; ?>

          <form method="post" action="booking.php?movie_id=<?= $movie_id ?>">
            <input type="hidden" name="movie_id" value="<?= $movie_id ?>" />
            <div style="margin-bottom:8px;">
              <label style="display:block; font-weight:600;">Rating</label>
              <select name="rating" style="width:100%; padding:8px; background:#1a1a1a; color:white; border:1px solid #333; border-radius: 9px;">
                <option value="">--</option>
                <option value="5">5</option>
                <option value="4">4</option>
                <option value="3">3</option>
                <option value="2">2</option>
                <option value="1">1</option>
              </select>
            </div>

            <div style="margin-bottom:8px;">
              <label style="display:block; font-weight:600;">Comment</label>
              <textarea name="comment" rows="4" style="width:100%; padding:8px; background:#1a1a1a; color:white; border:1px solid #333; border-radius: 9px;" placeholder="Share your thoughts..."></textarea>
            </div>

            <div>
              <button type="submit" name="review_submit" style="background:#ff2f2f; color:white; padding:10px 16px; border:none; border-radius:6px;">Submit Review</button>
            </div>
          </form>

          <div class="reviews-list" style="margin-top:12px;">
            <?php

              $createReviewsTable = "CREATE TABLE IF NOT EXISTS reviews (
                review_id INT AUTO_INCREMENT PRIMARY KEY,
                users_id INT NOT NULL,
                movie_id INT NOT NULL,
                rating TINYINT,
                comment TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX (users_id),
                INDEX (movie_id)
              ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
              @mysqli_query($con, $createReviewsTable);


              $revSql = "SELECT * FROM reviews WHERE movie_id = " . intval($movie_id) . " ORDER BY created_at DESC";
              $revRes = @mysqli_query($con, $revSql);
              if ($revRes && mysqli_num_rows($revRes) > 0) {
                while ($rv = mysqli_fetch_assoc($revRes)) {
                  $author = 'Guest';
                  if (!empty($rv['users_id'])) {
                    $userId = intval($rv['users_id']);

                    $uRes = @mysqli_query($con, "SELECT * FROM users WHERE users_id = " . $userId . " LIMIT 1");
                    if ($uRes && mysqli_num_rows($uRes) > 0) {
                      $u = mysqli_fetch_assoc($uRes);
                      if (!empty($u['username'])) {
                        $author = $u['username'];
                      } elseif (!empty($u['name'])) {
                        $author = $u['name'];
                      } elseif (!empty($u['email'])) {
                        $author = $u['email'];
                      } else {

                        $vals = array_values($u);
                        $author = !empty($vals[0]) ? $vals[0] : ('User ' . $userId);
                      }
                    }
                  }
                  echo '<div class="review-item" style="padding:8px; border-bottom:1px solid #222;">';
                  echo '<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;"><strong style="color:#fff;">' . htmlspecialchars($author) . '</strong><span style="color:#888; font-size:13px;">' . htmlspecialchars(date('Y-m-d H:i', strtotime($rv['created_at']))) . '</span></div>';
                  echo '<div style="margin-bottom:6px; color:#ffd700;">Rating: ' . (intval($rv['rating']) ? intval($rv['rating']) . '/5' : 'N/A') . '</div>';
                  echo '<div style="color:#ddd;">' . nl2br(htmlspecialchars($rv['comment'])) . '</div>';
                  echo '</div>';
                }
              } else {
                echo '<div style="color:#aaa;">No reviews yet. Be the first to review this movie.</div>';
              }
            ?>
          </div>
        </div>
      </div>
      <script>

        (function(){
          var sel = document.getElementById('theater_id');
          var dateInput = document.querySelector('input[name="booking_date"]');
          if(!sel || !dateInput) return;
          function trySetDate(opt){
            var day = opt.getAttribute('data-day');
            if(!day) return;
            if(/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/.test(day)){
              dateInput.value = day;
            }
          }
          sel.addEventListener('change', function(){
            var opt = sel.options[sel.selectedIndex];
            trySetDate(opt);
          });

          if(sel.options.length) trySetDate(sel.options[sel.selectedIndex]);
        })();
      </script>
      <?php
    }
    ?>
  </section>




<script src="https://cdn.jsdelivr.net/npm/flowbite@2/dist/flowbite.min.js"></script>
</body>

</html>