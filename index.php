<?php
include 'conn.php';
session_start();
$errorM = [
    'email' => '',
    'pass' => '',
    'general' => ''
];
$alert = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['login'])) {
        $email = $_POST['email'];
        $pass = $_POST['pass'];
        if (empty($email)) {
            $errorM['email'] = 'Email Required';
        }
        if (empty($pass)) {
            $errorM['pass'] = 'Password Required';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errorM['email'] = 'Email Is not valid!!';
        } else {
            $sql = "SELECT * FROM users WHERE email='$email'";
            $result = mysqli_query($conn, $sql);
            $user = mysqli_fetch_assoc($result);
            if ($user && password_verify($pass, $user['pass'])) {
                $_SESSION['id'] = $user['id'];
                $userId= $_SESSION['id'];
                $_SESSION['nom'] = $user['nom'];
            
                header("Location: home.php?id_user=$userId");
                exit();
            } else {
                $errorMe['general'] = "Invalid email or password";
                $message=$errorMe['general'];
                $alert="<div class='alert alert-danger alert-dismissible fade show mx-auto mt-3' style='width:500px; font-weight:bold;' role='alert'>
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                $message 
            </div>";
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <form method='post' class="mt-5 w-50 mx-auto bg-light shadow"style="background-color: white; padding: 10px 20px; border-radius: 10px;">
            <h2 class="text-center mb-2">Login</h2>
            <div class="my-2">
                <?= $alert ?>
                <input type="text" name="email" placeholder="Enter your email" class="form-control">
                <small class="text-danger"><?= $errorM['email'] ?></small>
            </div>
            <div class="my-2">
                <input type="password" name="pass" placeholder="Enter your password" class="form-control">
                <small class="text-danger"><?= $errorM['pass'] ?></small>
            </div>
            <div class="my-2">
                <button type="submit" class="btn btn-primary w-100" name="login">Login</button>
            </div>
            <p>Are you not register yet? <a href="register.php">Register-Now</a></p>
        </form>
    </div>
    <script type="module" src="bootstrap.js"></script>
</body>

</html>