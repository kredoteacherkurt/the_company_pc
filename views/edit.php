<?php
require_once "../classes/User.php";
session_start();
$user = new User();

$user = $user->getUser();
?>


<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<body class="bg-light">
    <?php include "navbar.php"; ?>



    <div class="row justify-content-center mt-5">
        <div class="col-4">
            <h2 class="text-center">EDIT USER</h2>
            <form action="../actions/edit.php" method="post">
                <div class="mb-3">
                    <label for="first_name" class="form-label ">First name</label>
                    <input type="text" name="first_name" id="first_name" class="form-control" value="<?php echo $user['first_name']; ?>">

                </div>
                <div class="mb-3">
                    <label for="last_name" class="form-label ">Last name</label>
                    <input type="text" name="last_name" id="last_name" class="form-control" value="<?php echo $user['last_name']; ?>">

                </div>
                <div class="mb-3">
                    <label for="username" class="form-label fw-bold ">Username</label>
                    <input type="text" name="username" id="username" class="form-control" value="<?php echo $user['username']; ?>">

                </div>

                <div class="text-end">
                    <a href=" ../views/dashboard.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-warning">Update</button>

                </div>
            </form>
        </div>
    </div>






    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

</body>

</html>