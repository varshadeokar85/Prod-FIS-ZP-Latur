<?php
include ('../include/conn.php');

if (isset($_POST['submit'])) {
$username = $_POST['username'];
$password = $_POST['password'];
 
$sql = mysqli_query($conn,"SELECT * FROM `users` WHERE username='$username' AND password='$password'");

  ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Login</title>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
    <?php
    if (mysqli_num_rows($sql) > 0) {
        header("Location: complint_master.php");
        exit;
    } else {
        echo "
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Invalid Login',
                text: 'Invalid Username or Password!',
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                window.location = 'login.php';
            });
        </script>";
    }
    ?>
    </body>
    </html>
    <?php
}
?>