<?php include('connect.php')?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>login form</title>
    <link rel="stylesheet" href="img.css">

    <!-- font-awesome link  start -->

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
      integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
    <!-- font-awesome link end -->

    <!-- bootstrap css link  start -->

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7"
      crossorigin="anonymous"
    />
    <!--  bootstrap css end-->
    <!-- tailwind link start -->
      <script src="https://cdn.tailwindcss.com"></script>
       <!-- tailwind link end -->

  </head>

  </head>
  <body class="bg-black">  
     <video autoplay loop muted playsinline id="bg-video">
    <source src="movies (2).mp4" type="video/mp4">
</video>  
    <div class="h1">
     <h1 class="text-3xl font-bold mt-4 ml-8 text-red-600 uppercase  ">movies flex</h1>
   </div>
    <div id="msg" class="max-w-xl mx-auto mt-5 text-center text-xs"></div>

    <h1 class="text-3xl font-bold text-center mt-20 text-white uppercase">Login form</h1>

    <div class="max-w-md mx-auto mt-8 bg-black p-8 rounded-lg shadow-md">
      
        <form action="login.php" method="post" role="form" class="php_email_form">
    
          <!-- input email  -->

          <div class="mb-4">
            <label class="block font-semibold mb-2  text-white">Email address</label>
            <input
              name="email"
              id="email"
              type="email"
              class="w-full border border-gray-300 rounded p-2 bg-gray-900 text-white"
              placeholder="Enter your email"
            />
            <span class="text-red-500 text-sm  invisible"
              >Please enter your email</span
            >
          </div>

          <!-- input password  -->

          <div class="mb-4 relative">
            <label class="block font-semibold mb-2 text-white">Password</label>
            <input
              name="password"
              id="password"
              type="password"
              class="w-full border border-gray-300 rounded p-2  bg-gray-900 text-white"
              placeholder="Enter your password"
            />
            <i class="fa-solid fa-eye absolute top-9 right-3 cursor-pointer text-white mt-1 " ></i>
            <span class="text-red-500 text-sm invisible"
              >Please enter your password</span
            >
          </div>
              
          <a href="register.php" 
  class="block text-blue-600 text-center mb-4 hover:underline">
   I don’t have an account. Should I register
  </a>

           <button type="submit" name="submit"  class="w-full bg-red-700 text-white py-2 rounded hover:bg-red-500 transition">Login </button>
          
        </form>
    
    </div>

    <!-- bootstrap javascript cdn  -->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"
      crossorigin="anonymous"
    ></script>

    <!-- jQuery cdn  -->
    <script
      src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
      integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    ></script>

    <!-- <script>
      $(document).ready(function () {
        

        $("i:nth(0)").click(function () {
          if ($("input:nth(2)").attr("type") == "password") {
            $("input:nth(2)").attr("type", "text");
            $("i:nth(0)").removeClass("fa-eye");
            $("i:nth(0)").addClass("fa-eye-slash");
          } else {
            $("input:nth(2)").attr("type", "password");
            $("i:nth(0)").addClass("fa-eye");
            $("i:nth(0)").removeClass("fa-eye-slash");
          }
        });

        $("i:nth(1)").click(function () {
          if ($("input:nth(3)").attr("type") == "password") {
            $("input:nth(3)").attr("type", "text");
            $("i:nth(1)").removeClass("fa-eye");
            $("i:nth(1)").addClass("fa-eye-slash");
          } else {
            $("input:nth(3)").attr("type", "password");
            $("i:nth(1)").addClass("fa-eye");
            $("i:nth(1)").removeClass("fa-eye-slash");
          }
        });




        $("form").submit(function (e) {
          e.preventDefault();

          let userName = $("input:nth(0)").val();
          let userEmail = $("input:nth(1)").val();
          let userPassword = $("input:nth(2)").val();
          let cPassword = $("input:nth(3)").val();

       if (userName == "") {
           $("span:nth(0)").removeClass("invisible");
    } else {
        $("span:nth(0)").addClass("invisible");
}

          if (userEmail == "") {
              $("span:nth(1)").removeClass("invisible");
        } else {
            $("span:nth(1)").addClass("invisible");
          }

          if (userPassword == "") {
              $("span:nth(2)").removeClass("invisible");
        } else {
              $("span:nth(2)").addClass("invisible");
          }

            if (cPassword == "") {
                $("span:nth(3)").removeClass("invisible");
            } else if (userPassword != cPassword) {
                $("span:nth(3)").removeClass("invisible");
                $("span:nth(3)").text("Password does not match");
            } else {
                $("span:nth(3)").addClass("invisible");
            }

          if (
            userName != "" &&
            userEmail != "" &&
            userPassword != "" &&
            cPassword != "" &&
            cPassword == userPassword
          ) {
            

             let msg = `<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4" role="alert">
                        <strong>Login Successful!</strong> Welcome back.
                     </div>`;



            $("#msg").append(msg);
          }
           setTimeout(() => {
        $("#msg").html("");
    }, 2000);
        });
      });
    </script> -->
  </body>
</html>

<?php
if(isset($_POST['submit'])){
    
    $email = $_POST['email'];
    $password = $_POST['password'];
    

    // print_r($_POST);

    $sql = "SELECT * FROM `users` WHERE users_email = '$email' and users_password = '$password'";

    $result = mysqli_query($con, $sql);

    if(mysqli_num_rows($result) > 0){
      $data = mysqli_fetch_array($result);

      $role = $data['roletype'];

      $_SESSION['uid'] = $data['users_id'];
      $_SESSION['type'] = $role;

      if($role == 1){
        echo "<script>alert('Admin Login Successful');</script>";
        echo "<script> window.location.href='portal.php'; </script>";

      }
      elseif($role == 2){
        echo "<script>alert('user Login Successful');</script>";
        echo "<script> window.location.href='index.php'; </script>";
  
      }else{
        
        echo "invalid user";
        
      }

    }


}



?>