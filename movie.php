<?php
include('connect.php');

if (!isset($_SESSION['uid'])) {
    echo "<script> window.location.href='login.php'; </script>";
}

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
                            <a href="Booking.php"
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
                            <a href="classes.php"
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
                            <a href="logout.php"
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


                <form class="grid grid-cols-2 gap-10" action="movie.php" method="post" enctype="multipart/form-data">
                    <div>
                        <label for="movie_title" class="block mb-2.5 text-sm font-medium text-heading">category</label>
                        <select name="cat_id"
                            class="block w-full px-3 py-2.5 bg-gray-200 border border-default-medium text-black text-heading text-sm rounded-lg focus:ring-brand focus:border-brand shadow-xs placeholder:text-body">
                            <option class="text-black" value="">select category</option>
                            <?php
                            $sql = "SELECT * FROM `category`";
                            $res = mysqli_query($con, $sql);
                            if (mysqli_num_rows($res) > 0) {
                                while ($data = mysqli_fetch_array($res)) {
                                    ?>
                                    <option class="text-black" value="<?= $data['cat_id'] ?>"><?= $data['cat_name'] ?></option> <?php


                                } ?>
                                <?php

                                
                            }else{
                                ?> <option value="" class="text-black">no category found</option> <?php 
                            }

                            ?>




                        </select>



                        <div>
                            <label for="movie_title" class="block mb-2.5 text-sm font-medium text-heading">title</label>
                            <input type="text" id="movie_title" name="movie_title"
                                class=" bg-gray-200 border border-default-medium  text-black text-sm rounded-lg  block w-full px-3 py-2.5"
                                placeholder="" required />
                        </div>

                        <div>
                            <label for="movie_description"
                                class="block mb-2.5 text-sm font-medium text-heading">description</label>
                            <input type="text" id="movie_description" name="movie_description"
                                class=" bg-gray-200 text-black border border-default-medium  text-heading text-sm rounded-lg focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                                placeholder="" required />
                        </div>

                        <div>
                            <label for="movie_relesedate"
                                class="block mb-2.5 text-sm font-medium text-heading">relesedate</label>
                            <input type="date" id="movie_relesedate" name="movie_relesedate"
                                class=" bg-gray-200 border text-black border-default-medium  text-heading text-sm rounded-lg focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                                placeholder="" required />
                        </div>

                        <div>
                            <label for="movie_thumbnail_image"
                                class="block mb-2.5 text-sm font-medium text-heading">thumbnail_image</label>

                            <input
                                class="cursor-pointer bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-lg focus:ring-brand focus:border-brand block w-full shadow-xs placeholder:text-body"
                                id="movie_thumbnail_image" type="file" name="movie_thumbnail_image">

                        </div>

                    </div>

                    <div>

                        <div>
                            <label for="movie_main_image" class="block mb-2.5 text-sm font-medium text-heading">main
                                image</label>
                            <input
                                class="cursor-pointer bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-lg focus:ring-brand focus:border-brand block w-full shadow-xs placeholder:text-body"
                                id="movie_main_image" type="file" name="movie_main_image">
                        </div>

                        <div>
                            <label for="movie_trailer"
                                class="block mb-2.5 text-sm font-medium text-heading">trailer</label>
                            <input
                                class="cursor-pointer bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-lg focus:ring-brand focus:border-brand block w-full shadow-xs placeholder:text-body"
                                id="movie_trailer" type="file" name="movie_trailer">
                        </div>

                        <div>
                            <label for="movie_rating"
                                class="block mb-2.5 text-sm font-medium text-heading">rating</label>
                            <input type="text" id="movie_rating" name="movie_rating"
                                class=" bg-gray-200 border text-black border-default-medium  text-heading text-sm rounded-lg focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                                placeholder="" required />
                        </div>

                        <div>
                            <label for="movie_duration"
                                class="block mb-2.5 text-sm font-medium text-heading">duration</label>
                            <input type="time" id="movie_duration" name="movie_duration"
                                class=" bg-gray-200 border text-black border-default-medium  text-heading text-sm rounded-lg focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                                placeholder="" required />
                        </div>





                        <div>
                            <label for="movie_language"
                                class="block mb-2.5 text-sm font-medium text-heading">language</label>
                            <input type="text" id="movie_language" name="movie_language"
                                class=" bg-gray-200 border border-default-medium  text-heading text-sm rounded-lg focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                                placeholder="" required />
                        </div>


                        <div class="pt-5 col-span-2">

                            <button class="bg-green-500 px-3 py-2 rounded-lg" value="add" name="add"
                                type="submit">add</button>
                            <button class="bg-blue-400 px-3 py-2 rounded-lg" name="update" type="submit">update</button>
                        </div>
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
                    <th class="px-4 py-2 text-sm font-semibold  border-b">Name</th>
                    <th class="px-4 py-2 text-sm font-semibold  border-b">category</th>
                    <th class="px-4 py-2 text-sm font-semibold  border-b">relesedate</th>
                    <th class="px-4 py-2 text-sm font-semibold  border-b">poster</th>
                    <th class="px-4 py-2 text-sm font-semibold  border-b">Action</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $sql = "SELECT movies.*, category.cat_name 
        FROM movies
        INNER JOIN category 
        ON movies.cat_id = category.cat_id";
                $res = mysqli_query($con, $sql);
                if (mysqli_num_rows($res) > 0) {
                    while ($data = mysqli_fetch_array($res)) {
                        ?>
                        <tr>
                            <td class="px-4 py-2 border-b"><?= $data['movie_id'] ?></td>
                            <td class="px-4 py-2 border-b"><?= $data['movie_title'] ?></td>
                            <td class="px-4 py-2 border-b"><?= $data['cat_name'] ?></td>
                            <td class="px-4 py-2 border-b"><?= $data['movie_relesedate'] ?></td>
                            <td class="px-4 py-2 border-b"><img src="uploads/<?= $data['movie_thumbnail_image'] ?>"
                                    height="50" width="50" alt=""></td>

                            <td class="px-4 py-2 border-b space-x-2">
                                <a href="category.php?edit_id=<?= $data['cat_id'] ?>"
                                    class="bg-green-500 text-white px-3 py-1.5 rounded-md text-sm">
                                    Edit
                                </a>
                                <a href="category.php?delete_id=<?= $data['cat_id'] ?>"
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
    $cat_id = $_POST['cat_id'];
    $movie_title = $_POST['movie_title'];
    $movie_description = $_POST['movie_description'];
    $movie_relesedate = $_POST['movie_relesedate'];

    $movie_thumbnail_image = $_FILES['movie_thumbnail_image']['name'];
    $tmp_movie_thumbnail_image = $_FILES['movie_thumbnail_image']['tmp_name'];

    $movie_main_image = $_FILES['movie_main_image']['name'];
    $tmp_movie_main_image = $_FILES['movie_main_image']['tmp_name'];

    $movie_trailer = $_FILES['movie_trailer']['name'];
    $tmp_movie_trailer = $_FILES['movie_trailer']['tmp_name'];


    $movie_rating = $_POST['movie_rating'];
    $movie_duration = $_POST['movie_duration'];
    $movie_language = $_POST['movie_language'];

    move_uploaded_file($tmp_movie_thumbnail_image, "uploads/$movie_thumbnail_image");
    move_uploaded_file($tmp_movie_main_image, "uploads/$movie_main_image");
    move_uploaded_file($tmp_movie_trailer, "uploads/$movie_trailer");



    $sql = "INSERT INTO `movies`(`movie_title`, `movie_description`, `movie_relesedate`, `movie_thumbnail_image`, `movie_main_image`, `movie_trailer`, `movie_rating`, `movie_duration`, `movie_language`, `cat_id`) VALUES ('$movie_title','$movie_description','$movie_relesedate','$movie_thumbnail_image','$movie_main_image','$movie_trailer','$movie_rating','$movie_duration','$movie_language','$cat_id')";

    if (mysqli_query($con, $sql)) {
        echo "<script> alert('movie added successfully'); </script>";
        echo "<script> window.location.href='movie.php'; </script>";

    } else {
        echo "<script> alert('movie not added'); </script>";
    }
}
?>