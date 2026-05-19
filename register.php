<?php // https://www.geeksforgeeks.org/php/creating-a-registration-and-login-system-with-php-and-mysql
include 'config.php';

$message = "";
$toastClass = "";

if (!empty($_POST['email']) && !empty($_POST['password_hash'])) {
    $first_name = ($_POST['first_name']);
    $last_name = ($_POST['last_name']);
    $email = ($_POST['email']);
    $phone = ($_POST['phone']);
    $pass = ($_POST['password_hash']);
    $password_hash = password_hash($pass, PASSWORD_DEFAULT);
    $created_at = date('Y-m-d');

    $paring = "INSERT INTO `users`(role, first_name, last_name, email, phone, password_hash, created_at) VALUES ('User', '$first_name', '$last_name', '$email', '$phone', '$password_hash', '$created_at')";
    $valjund = mysqli_query($yhendus, $paring);

    if ($valjund) {
        header('Location: adminlogin.php');
        exit();
    }
}
print_r($_POST);
?>
        <?php

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href=
"https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href=
"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
    <link rel="shortcut icon" href=
"https://cdn-icons-png.flaticon.com/512/295/295128.png">
    <script src=
"https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <title>Registration</title>
</head>

<body class="bg-light">
    <div class="container p-5 d-flex flex-column align-items-center">
        <?php if ($message): ?>
            <div class="toast align-items-center text-white border-0" 
          role="alert" aria-live="assertive" aria-atomic="true"
                style="background-color: <?php echo $toastClass; ?>;">
                <div class="d-flex">
                    <div class="toast-body">
                        <?php echo $message; ?>
                    </div>
                    <button type="button" class="btn-close
                    btn-close-white me-2 m-auto" 
                          data-bs-dismiss="toast"
                        aria-label="Close"></button>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php" class="form-control mt-5 p-4"
            style="height:auto; width:380px;
            box-shadow: rgba(60, 64, 67, 0.3) 0px 1px 2px 0px,
            rgba(60, 64, 67, 0.15) 0px 2px 6px 2px;">
            <div class="row text-center">
                <i class="fa fa-user-circle-o fa-3x mt-1 mb-2" style="color: green;"></i>
                <h5 class="p-4" style="font-weight: 700;">Create Your Account</h5>
            </div>


        <div>
            <label>Eesnimi:</label>
            <input type="text" name="first_name" id="first_name" required>
        </div>

        <div>
            <label>Perekonnanimi:</label>
            <input type="text" name="last_name" id="last_name" required>
        </div>

        <div>
            <label>Email:</label>
            <input type="text" name="email" id="email" required>
        </div>

        <div>
            <label>Telefon:</label>
            <input type="text" name="phone" id="phone" required>
        </div>

        <div>
            <label>Parool:</label>
            <input type="password" name="password_hash" id="password_hash" required>
        </div>

        <div>
            <input type="submit" value="Loo konto">
        </div>

        <div>
            <a href="adminlogin.php">Login</a>
        </div>

    </form>
</body>

</html>
