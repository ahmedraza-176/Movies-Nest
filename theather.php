<?php
include('connect.php');

if (!isset($_SESSION['uid'])) {
    echo "<script> window.location.href='login.php'; </script>";
    exit;
}

// Verify user is admin by checking the database (more reliable than trusting session alone)
// $isAdmin = false;
// $userId = intval($_SESSION['uid']);
// $uRes = @mysqli_query($con, "SELECT roletype FROM users WHERE users_id = " . $userId . " LIMIT 1");
// if ($uRes && mysqli_num_rows($uRes) > 0) {
//     $u = mysqli_fetch_assoc($uRes);
//     if (isset($u['roletype']) && intval($u['roletype']) === 1) {
//         $isAdmin = true;
//     }
// }
// if (!$isAdmin) {
//     echo "<script>alert('Access Denied: Admin only'); window.location.href='index.php'; </script>";
//     exit;
// }

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.css" rel="stylesheet" />


</head>
<style>
    body {
        background-color: black;
        color: white;
    }
</style>

<body>
    <div class="w-full flex gap-20 justify-center items-center min-h-screen">

        <div>
            <aside id="default-sidebar"
                class="fixed top-0 left-0 z-40 w-64 h-full transition-transform -translate-x-full sm:translate-x-0"
                aria-label="Sidebar">
                <div class="h-full px-3 py-4 overflow-y-auto bg-neutral-primary-soft border-e border-default">
                    <ul class="space-y-2 font-medium">
                        <li>
                            <a href="category.php"
                                class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                                <svg class="w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M10 6.025A7.5 7.5 0 1 0 17.975 14H10V6.025Z" />
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M13.5 3c-.169 0-.334.014-.5.025V11h7.975c.011-.166.025-.331.025-.5A7.5 7.5 0 0 0 13.5 3Z" />
                                </svg>
                                <span class="ms-3">category</span>
                            </a>
                        </li>
                        <li>
                            <a href="movie.php"
                                class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                                <svg class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand"
                                    aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M15 5v14M9 5v14M4 5h16a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z" />
                                </svg>
                                <span class="flex-1 ms-3 whitespace-nowrap">movie</span>
                                <span
                                    class="bg-neutral-secondary-medium border border-default-medium text-heading text-xs font-medium px-1.5 py-0.5 rounded-sm">Pro</span>
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                                <svg class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand"
                                    aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 13h3.439a.991.991 0 0 1 .908.6 3.978 3.978 0 0 0 7.306 0 .99.99 0 0 1 .908-.6H20M4 13v6a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-6M4 13l2-9h12l2 9M9 7h6m-7 3h8" />
                                </svg>
                                <span class="flex-1 ms-3 whitespace-nowrap">booking</span>
                                <span
                                    class="inline-flex items-center justify-center w-4.5 h-4.5 ms-2 text-xs font-medium text-fg-danger-strong bg-danger-soft border border-danger-subtle rounded-full">2</span>
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                                <svg class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand"
                                    aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                        d="M16 19h4a1 1 0 0 0 1-1v-1a3 3 0 0 0-3-3h-2m-2.236-4a3 3 0 1 0 0-4M3 18v-1a3 3 0 0 1 3-3h4a3 3 0 0 1 3 3v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1Zm8-10a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                                <span class="flex-1 ms-3 whitespace-nowrap">classes</span>
                            </a>
                        </li>
                        <li>
                            <a href="theather.php"
                                class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                                <svg class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand"
                                    aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 10V6a3 3 0 0 1 3-3v0a3 3 0 0 1 3 3v4m3-2 .917 11.923A1 1 0 0 1 17.92 21H6.08a1 1 0 0 1-.997-1.077L6 8h12Z" />
                                </svg>
                                <span class="flex-1 ms-3 whitespace-nowrap">theather</span>
                            </a>
                        </li>
                        <li>
                            <a href="portal.php"
                                class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                                <svg class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand"
                                    aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M16 12H4m12 0-4 4m4-4-4-4m3-4h2a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3h-2" />
                                </svg>
                                <span class="flex-1 ms-3 whitespace-nowrap">portal</span>
                            </a>
                        </li>
                        <li>
                            <a href="#"
                                class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                                <svg class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand"
                                    aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M16 12H4m12 0-4 4m4-4-4-4m3-4h2a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3h-2" />
                                </svg>
                                <span class="flex-1 ms-3 whitespace-nowrap">log out</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </aside>
        </div>


        <div class="p-10">

            <div>


                <form class="grid grid-cols-2 gap-10" action="theather.php" method="post" enctype="multipart/form-data">
                    <div>
                        <label for="movie_title" class="block mb-2.5 text-sm font-medium text-heading">category</label>
                        <select name="movie_id"
                            class="block w-full px-3 py-2.5 bg-gray-200 border border-default-medium text-black text-heading text-sm rounded-lg focus:ring-brand focus:border-brand shadow-xs placeholder:text-body">
                            <option class="text-black" value="">select movies</option>
                            <?php
                            $sql = "SELECT * FROM `movies`";
                            $res = mysqli_query($con, $sql);
                            if (mysqli_num_rows($res) > 0) {
                                while ($data = mysqli_fetch_array($res)) {
                                    ?>
                                    <option class="text-black" value="<?= $data['movie_id'] ?>"><?= $data['movie_title'] ?>
                                    </option> <?php


                                } ?>
                                <?php


                            } else {
                                ?>
                                <option value="" class="text-black">no movie found</option> <?php
                            }

                            ?>




                        </select>



                        <div>
                            <label for="show_day" class="block mb-2.5 text-sm font-medium text-heading">show day</label>
                            <input type="text" id="show_day" name="show_day"
                                class=" bg-gray-200 border border-default-medium  text-black text-sm rounded-lg  block w-full px-3 py-2.5"
                                placeholder="" required />
                        </div>

                        <div>
                            <label for="show_day_2"
                                class="block mb-2.5 text-sm font-medium text-heading">show_day_2</label>
                            <input type="text" id="show_day_2" name="show_day_2"
                                class=" bg-gray-200 border border-default-medium  text-black text-sm rounded-lg  block w-full px-3 py-2.5"
                                placeholder="" required />
                        </div>

                        <div>
                            <label for="show_day_3"
                                class="block mb-2.5 text-sm font-medium text-heading">show_day_3</label>
                            <input type="text" id="show_day_3" name="show_day_3"
                                class=" bg-gray-200 border border-default-medium  text-black text-sm rounded-lg  block w-full px-3 py-2.5"
                                placeholder="" required />
                        </div>


                        <div>
                            <label for="show_date" class="block mb-2.5 text-sm font-medium text-heading">show
                                date</label>
                            <input type="date" id="show_date" name="show_date"
                                class=" bg-gray-200 text-black border border-default-medium  text-heading text-sm rounded-lg focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                                placeholder="" required />
                        </div>

                        <div>
                            <label for="show_time" class="block mb-2.5 text-sm font-medium text-heading">show
                                time</label>
                            <input type="time" id="show_time" name="show_time"
                                class=" bg-gray-200 border text-black border-default-medium  text-heading text-sm rounded-lg focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                                placeholder="" required />
                        </div>

                        <div>
                            <label for="show_time_2"
                                class="block mb-2.5 text-sm font-medium text-heading">show_time_2</label>
                            <input type="time" id="show_time_2" name="show_time_2"
                                class=" bg-gray-200 border text-black border-default-medium  text-heading text-sm rounded-lg focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                                placeholder="" required />
                        </div>

                        <div>
                            <label for="show_time_3"
                                class="block mb-2.5 text-sm font-medium text-heading">show_time_3</label>
                            <input type="time" id="show_time_3" name="show_time_3"
                                class=" bg-gray-200 border text-black border-default-medium  text-heading text-sm rounded-lg focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                                placeholder="" required />
                        </div>

                        <div>
                            <label for="show_time"
                                class="block mb-2.5 text-sm font-medium text-heading">show_time_4</label>
                            <input type="time" id="show_time_4" name="show_time_4"
                                class=" bg-gray-200 border text-black border-default-medium  text-heading text-sm rounded-lg focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                                placeholder="" required />
                        </div>

                        <div>
                            <label for="ticket_price" class="block mb-2.5 text-sm font-medium text-heading">ticket
                                price</label>
                            <input type="text" id="ticket_price" name="ticket_price"
                                class=" bg-gray-200 border text-black border-default-medium  text-heading text-sm rounded-lg focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                                placeholder="" required />
                        </div>
                        <div>
                            <label for="location" class="block mb-2.5 text-sm font-medium text-heading">location</label>
                            <input type="text" id="location" name="location"
                                class=" bg-gray-200 border text-black border-default-medium  text-heading text-sm rounded-lg focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                                placeholder="" required />
                        </div>
                        <div class="pt-5 col-span-2">

                            <button class="bg-green-500 px-3 py-2 rounded-lg" value="add" name="add"
                                type="submit">add</button>
                            <button class="bg-blue-400 px-3 py-2 rounded-lg" name="update" type="submit">update</button>
                        </div>





                    </div>

                    <div>









                    </div>



                </form>




            </div>







        </div>

    </div>
    <div>
        <table class="ml-80  w-4/6 border border-gray-300 rounded-lg overflow-hidden">
            <thead>
                <tr>
                    <th class="px-4 py-2 text-sm font-semibold  border-b">#</th>
                    <th class="px-4 py-2 text-sm font-semibold  border-b">show day</th>
                    <th class="px-4 py-2 text-sm font-semibold  border-b">show date</th>
                    <th class="px-4 py-2 text-sm font-semibold  border-b">show time</th>
                    <th class="px-4 py-2 text-sm font-semibold  border-b">ticket price</th>
                    <th class="px-4 py-2 text-sm font-semibold  border-b">location</th>
                    <th class="px-4 py-2 text-sm font-semibold  border-b">Action</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $sql = "SELECT theater_schedule.*, movies.movie_title, category.cat_name
                        FROM theater_schedule
                        INNER JOIN movies ON movies.movie_id = theater_schedule.movie_id
                        INNER JOIN category on category.cat_id = movies.cat_id";
                $res = mysqli_query($con, $sql);
                if (mysqli_num_rows($res) > 0) {
                    while ($data = mysqli_fetch_array($res)) {
                        ?>
                        <tr>
                            <td class="px-4 py-2 border-b"><?= $data['theater_id'] ?></td>
                            <td class="px-4 py-2 border-b"><?= $data['show_day'] ?></td>
                            <td class="px-4 py-2 border-b"><?= $data['show_date'] ?></td>
                            <td class="px-4 py-2 border-b"><?= $data['show_time'] ?></td>
                            <td class="px-4 py-2 border-b"><?= $data['ticket_price'] ?></td>
                            <td class="px-4 py-2 border-b"><?= $data['location'] ?></td>


                            <td class="px-4 py-2 border-b space-x-2">
                                <a href="category.php?edit_id=<?= $data['theater_id'] ?>"
                                    class="bg-green-500 text-white px-3 py-1.5 rounded-md text-sm">
                                    Edit
                                </a>
                                <a href="category.php?delete_id=<?= $data['theater_id'] ?>"
                                    class="bg-red-500 text-white px-3 py-1.5 rounded-md text-sm">
                                    Delete
                                </a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='3' class='px-4 py-3 text-center text-gray-500'>No data</td></tr>";
                }
                ?>
            </tbody>
        </table>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2/dist/flowbite.min.js"></script>

</body>

</html>
<?php

if (isset($_POST['add'])) {
    $movie_id = $_POST['movie_id'];
    $showday = $_POST['show_day'];
    $showday2 = $_POST['show_day_2'];
    $showday3 = $_POST['show_day_3'];
    $showday4 = $_POST['show_day_4'];

    $showdate = $_POST['show_date'];

    $showtime = $_POST['show_time'];
    $showtime2 = $_POST['show_time_2'];
    $showtime3 = $_POST['show_time_3'];
    $showtime4 = $_POST['show_time_4'];
    $ticketprice = $_POST['ticket_price'];
    $location = $_POST['location'];

    $sql = "INSERT INTO `theater_schedule`(`movie_id`, `show_day`, `show_day_2`, `show_day_3`, `show_day_4`, `show_date`, `show_time`, `show_time_2`, `show_time_3`, `show_time_4`, `ticket_price`, `location`) VALUES ( '$movie_id', '$showday', '$showday2', '$showday3', '$showday4', '$showdate', '$showtime', 
    '$showtime2', '$showtime3', '$showtime4', '$ticketprice', '$location')";

    if (mysqli_query($con, $sql)) {
        echo "<script> alert('movie added successfully'); </script>";
        echo "<script> window.location.href='movie.php'; </script>";

    } else {
        echo "<script> alert('movie not added'); </script>";
    }
}
?>