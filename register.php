<?php include('connect.php') ?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>register form</title>
    <link rel="stylesheet" href="img.css">

    <!-- font-awesome link  -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- bootstrap css link  -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous" />
    <!-- tailwind link start -->

    <script src="https://cdn.tailwindcss.com"></script>

    <!-- tailwind link end  -->

</head>

<body class="" style="background-color: black;">
    <video autoplay loop muted playsinline id="bg-video">
        <source src="movies (2).mp4" type="video/mp4">
    </video>

    <div class="h1">
        <h1 class="text-3xl font-bold mt-3 ml-8 text-red-600 uppercase  ">movies flex</h1>
    </div>
    <div id="msg" class="text-xs font-bold text-center   max-w-xl mx-auto mt-5"></div>

    <h1 class="text-3xl font-bold text-center mt-20 text-white uppercase"> register Form</h1>

    <div class="max-w-md mx-auto mt-8 bg-black p-8 rounded-lg shadow-md">

        <form action="register.php" method="post" role="form" class="php_email_form">
            <!-- input name  -->

            <div class="mb-4">
                <label class="block font-semibold mb-2 text-white">Name</label>
                <input type="text" name="name" id="name"
                    class="w-full border border-gray-300 rounded p-2  bg-gray-900 text-white"
                    placeholder="Enter your name" />
                <span class="text-red-500 text-sm  invisible">Please enter you name</span>
            </div>

            <!-- input email  -->

            <div class="mb-4">
                <label class="block font-semibold mb-2 text-white">Email address</label>
                <input name="email" id="email" type="email"
                    class="w-full border border-gray-300 rounded p-2 bg-gray-900 text-white"
                    placeholder="Enter your email" />
                <span class="text-red-500 text-sm  invisible">Please enter you email</span>
            </div>

            <!-- input password  -->

            <div class="mb-4 relative">
                <label class="block font-semibold mb-2 text-white">Password</label>
                <input name="password" id="password" type="password"
                    class="w-full border border-gray-300 rounded p-2 bg-gray-900 text-white"
                    placeholder="Enter your password" />
                <i class="fa-solid fa-eye absolute top-9 right-3 cursor-pointer  text-white mt-2"></i>
                <span class="text-red-500 text-sm  invisible">Please enter your password</span>
            </div>

            <!-- input confirm password  -->

            <div class="mb-4 relative">
                <label class="block font-semibold mb-2 text-white ">Confirm Password</label>
                <input name="c_password" id="c_password" type="password"
                    class="w-full border border-gray-300 rounded p-2 bg-gray-900 text-white"
                    placeholder="Confirm  your Password" />
                <i class="fa-solid fa-eye absolute top-9 right-3 cursor-pointer  text-white mt-2"></i>
                <span class="text-red-500 text-sm  invisible">Please enter your confirm password</span>
            </div>

            <button type="submit" name="submit" id="submit"
                class="w-full bg-red-700 text-white py-2 rounded hover:bg-red-500 transition">Submit</button>
            <a href="login.php" class="block text-blue-600 text-center mt-3 hover:underline">
                Already have an account? login
            </a>

        </form>
    </div>

    <!-- bootstrap javascript cdn  -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"
        crossorigin="anonymous"></script>

    <!-- jQuery cdn  -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

</body>

</html>

<?php
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $c_password = $_POST['c_password'];

    // print_r($_POST);

    $sql = "INSERT INTO `users`(`users_name`, `users_email`, `users_password`, `roletype`) VALUES ('$name' , '$email' , '$password' , '2')";

    if (mysqli_query($con, $sql)) {
        echo "New record created successfully";
        echo "<script> window.location.href='login.php'; </script>";


    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

}



?>