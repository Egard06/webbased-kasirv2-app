<?php
include 'config.php';
session_start();

if(isset($_POST['Login'])) 
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($dbconnect, "SELECT * FROM user WHERE username='$username' AND password='$password'");
    $data = mysqli_fetch_assoc($query);
    $check = mysqli_num_rows($query);

    if (!$check) {
        $_SESSION['error'] = 'Username & password salah';
    } else {
        $_SESSION['userid'] = $data['id_user'];
        $_SESSION['nama_user'] = $data['nama_user'];
        $_SESSION['role_id'] = $data['role_id'];

        if ($_SESSION['role_id'] == 1) {
            //redirect ke halaman kasir.php
            header('Location:index.php');
        }
        if ($_SESSION['role_id'] == 2) {
            //redirect ke halaman kasir.php
            header('Location:kasir.php');
        } else {
            
            $_SESSION['error'] = 'Anda tidak memiliki izin untuk mengakses aplikasi kasir.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="bootstrap/dist/css/bootstrap.css">
        <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
        <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
        <link rel='stylesheet' href='index.css'>
        
        <title>Form Login Kasir </title>
    </head>
    <body>
        <section>
            <div class="container">
                <?php if(isset($_SESSION['error']) && $_SESSION['error'] != '') {?>
                    <div class="alert alert-danger" role="alert">
                        <?= $_SESSION['error'] ?>
                    </div>
                    <?php }
                    $_SESSION['error'] = '';
                    ?>
                    <div class="form-box">
                        <div class="form-value">
                            <form method="post">
                            <form method="post">
                            <h2>Login Aplikasi Kasir</h2>
                            <div class="inputbox"> <ion-icon name="mail-outline"></ion-icon> <input type="text" name="username" required> <label>Username</label> </div>
                            <div class="inputbox"> <ion-icon name="lock-closed-outline"></ion-icon> <input type="password" name="password" required> <label>Password</label> </div>
                            <input type="submit" name="Login" value="Login" class="btn btn-primary">
</form>

                            </form>
                        </div>
                    </div>
                </div>
        </section> 
    </body>
</html>