<?php include('connect.php');

if (!isset($_SESSION['uid'])) {
  echo "<script> window.location.href='login.php'; </script>";
  exit;
}


$booking_id = isset($_GET['booking_id']) ? intval($_GET['booking_id']) : 0;

if ($booking_id <= 0) {
  echo '<p style="color:red; padding:20px;">Invalid booking ID.</p>';
  exit;
}


$bookingSql = "SELECT b.*, ts.movie_id, ts.ticket_price, ts.show_day, ts.show_time FROM booking b 
               JOIN theater_schedule ts ON b.theater_id = ts.theater_id 
               WHERE b.booking_id = " . $booking_id . " AND b.users_id = " . intval($_SESSION['uid']) . " LIMIT 1";
$bookingRes = mysqli_query($con, $bookingSql);

if (!$bookingRes || mysqli_num_rows($bookingRes) === 0) {
  echo '<p style="color:red; padding:20px;">Booking not found or unauthorized.</p>';
  exit;
}

$booking = mysqli_fetch_assoc($bookingRes);
$movie_id = $booking['movie_id'];


$movieSql = "SELECT * FROM movies WHERE movie_id = " . intval($movie_id) . " LIMIT 1";
$movieRes = mysqli_query($con, $movieSql);
$movie = mysqli_fetch_assoc($movieRes);


$poster = 'assets/images/default-thumbnail.jpg';
if (!empty($movie['movie_main_image'])) {
  $poster = (stripos($movie['movie_main_image'], 'http') === 0 || strpos($movie['movie_main_image'], '/') === 0) ? $movie['movie_main_image'] : 'uploads/' . $movie['movie_main_image'];
}


$screens = array('01', '02', '03', '04', '05');
$rows = array('A', 'B', 'C', 'D', 'E', 'F', 'G', 'H');


$seed = abs(crc32($booking_id)) % 100000;
srand($seed);

$screen = $screens[array_rand($screens)];
$row = $rows[array_rand($rows)];
$seat = str_pad(rand(1, 20), 2, '0', STR_PAD_LEFT);


$showDay = isset($booking['show_day']) ? $booking['show_day'] : $booking['booking_date'];
$showTime = isset($booking['show_time']) ? $booking['show_time'] : 'TBD';
$ticketPrice = isset($booking['ticket_price']) ? $booking['ticket_price'] : '0';


$barcodeCode = 'BK' . str_pad($booking_id, 6, '0', STR_PAD_LEFT) . 'U' . str_pad(intval($_SESSION['uid']), 6, '0', STR_PAD_LEFT);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Ticket</title>
    <link rel="stylesheet" href="ticket_style.css">
    <style>
      body {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        background: black;
        font-family: sans-serif;
      }
    </style>
</head>
<body>

<div class="ticket">
    <div class="ticket-top">
        <img src="<?= htmlspecialchars($poster) ?>" class="poster" alt="Movie Poster" onerror="this.src='assets/images/default-thumbnail.jpg'">

        <div class="details">
            <h2><?= htmlspecialchars($movie['movie_title'] ?? 'Unknown Movie') ?></h2>

            <div class="info-grid">
                <div><span>Screen</span><?= htmlspecialchars($screen) ?></div>
                <div><span>Row</span><?= htmlspecialchars($row) ?></div>
                <div><span>Seat</span><?= htmlspecialchars($seat) ?></div>

                <div><span>Price</span><?= htmlspecialchars($ticketPrice) ?></div>
                <div><span>Date</span><?= htmlspecialchars($showDay) ?></div>
                <div><span>Time</span><?= htmlspecialchars($showTime) ?></div>

                <div><span>Persons</span><?= intval($booking['person']) ?></div>
                <div><span>Booking ID</span><?= htmlspecialchars($booking_id) ?></div>
            </div>
        </div>
    </div>

    <div class="ticket-bottom">
        <div class="barcode"></div>
        <p class="code"><?= htmlspecialchars($barcodeCode) ?></p>
    </div>
    <div style="margin-top: 20px; text-align: center;">
    <a href="index.php" style="display: inline-block; padding: 12px 24px; margin-bottom: 5px; background: transparent; color: black; text-decoration: none; border-radius: 6px;">Back to Home</a>
    </div>
</div>

</body>
</html>
