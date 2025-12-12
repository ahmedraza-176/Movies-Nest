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
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>
<style>
    body {
        background-color: black;
        color: white;
    }
</style>

<body>
    

    <?php
    error_reporting(0);
    $edit_id = isset($_GET['edit_id']) ? intval($_GET['edit_id']) : 0;

    $sql = "SELECT * FROM `category` WHERE cat_id = $edit_id";
    $res = mysqli_query($con, $sql);
    $edit_data = mysqli_fetch_array($res);

    // print_r($edit_data);
    

    ?>
    
    <div class="grid grid-cols-3 gap-18 pt-4 pr-5 ">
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
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                           d="M10 6.025A7.5 7.5 0 1 0 17.975 14H10V6.025Z" />
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                           d="M13.5 3c-.169 0-.334.014-.5.025V11h7.975c.011-.166.025-.331.025-.5A7.5 7.5 0 0 0 13.5 3Z" />
                     </svg>
                     <span class="ms-3">category</span>
                  </a>
               </li>
               <li>
                  <a href="movie.php"
                     class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                     <svg class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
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
                     <svg class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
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
                     <svg class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                           d="M16 19h4a1 1 0 0 0 1-1v-1a3 3 0 0 0-3-3h-2m-2.236-4a3 3 0 1 0 0-4M3 18v-1a3 3 0 0 1 3-3h4a3 3 0 0 1 3 3v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1Zm8-10a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                     </svg>
                     <span class="flex-1 ms-3 whitespace-nowrap">classes</span>
                  </a>
               </li>
               <li>
                  <a href="#"
                     class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                     <svg class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                           d="M9 10V6a3 3 0 0 1 3-3v0a3 3 0 0 1 3 3v4m3-2 .917 11.923A1 1 0 0 1 17.92 21H6.08a1 1 0 0 1-.997-1.077L6 8h12Z" />
                     </svg>
                     <span class="flex-1 ms-3 whitespace-nowrap">theather</span>
                  </a>
               </li>
               <li>
                  <a href="#"
                     class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                     <svg class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                           d="M16 12H4m12 0-4 4m4-4-4-4m3-4h2a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3h-2" />
                     </svg>
                     <span class="flex-1 ms-3 whitespace-nowrap">users</span>
                  </a>
               </li>
               <li>
                  <a href="#"
                     class="flex items-center px-2 py-1.5 text-body rounded-base hover:bg-neutral-tertiary hover:text-fg-brand group">
                     <svg class="shrink-0 w-5 h-5 transition duration-75 group-hover:text-fg-brand" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                           d="M16 12H4m12 0-4 4m4-4-4-4m3-4h2a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3h-2" />
                     </svg>
                     <span class="flex-1 ms-3 whitespace-nowrap">log out</span>
                  </a>
               </li>
            </ul>
         </div>
      </aside>
        </div>
        <div class="flex flex-col">


            <form class="" method="post" action="category.php">
                <label for="text" class="block mb-2.5 text-sm font-medium text-heading">add category</label>
                <div>
                    <input type="hidden" name="catid" value="<?= $edit_data['cat_id'] ?? '' ?>">
                </div>
                <input type="category" id="category" name="category" aria-describedby="helper-text-explanation"
                    class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                    placeholder="enter category name" value="<?= $edit_data['cat_name'] ?>">

                <div class="pt-5">

                    <button class="bg-green-500 px-3 py-2 rounded-lg" name="add" type="submit">add</button>
                    <button class="bg-blue-400 px-3 py-2 rounded-lg" name="update" type="submit">update</button>
                </div>

            </form>

        </div>

        <div>
            <table class="w-full border border-gray-300 rounded-lg overflow-hidden">
                <thead>
                    <tr>
                        <th class="px-4 py-2 text-sm font-semibold  border-b">#</th>
                        <th class="px-4 py-2 text-sm font-semibold  border-b">Name</th>
                        <th class="px-4 py-2 text-sm font-semibold  border-b">Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $sql = "SELECT * FROM `category`";
                    $res = mysqli_query($con, $sql);
                    if (mysqli_num_rows($res) > 0) {
                        while ($data = mysqli_fetch_array($res)) {
                            ?>
                            <tr>
                                <td class="px-4 py-2 border-b"><?= $data['cat_id'] ?></td>
                                <td class="px-4 py-2 border-b"><?= $data['cat_name'] ?></td>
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


    </div>


</body>

</html>

<?php
if (isset($_POST['add'])) {
    $name = $_POST['category'];

    $sql = "INSERT INTO `category`(`cat_name`) VALUES ('$name')";

    if (mysqli_query($con, $sql)) {
        echo "<script> alert('category added successfully'); </script>";
        echo "<script> window.location.href='category.php'; </script>";

    } else {
        echo "<script> alert('category not added'); </script>";
    }
}

if (isset($_POST['update'])) {
    $catid = $_POST['catid'];
    $name = $_POST['category'];

    $sql = "UPDATE `category` SET `cat_name`='$name' WHERE `cat_id`=$catid";

    if (mysqli_query($con, $sql)) {
        echo "<script> alert('category updated successfully'); </script>";
        echo "<script> window.location.href='category.php'; </script>";
    } else {
        echo "<script> alert('category not updated'); </script>";
    }
}

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $sql = "DELETE FROM `category` WHERE `cat_id`='$delete_id'";

    if (mysqli_query($con, $sql)) {
        echo "<script> alert('category deleted successfully'); </script>";
        echo "<script> window.location.href='category.php'; </script>";
    } else {
        echo "<script> alert('category not deleted'); </script>";
    }
}


?>