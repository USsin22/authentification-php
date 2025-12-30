<?php
include 'conn.php';
session_start();
$errorM = [
    'email' => '',
    'pass' => '',
    'general' => '',
    'nom' => '',
    'prenom' => ''
];
$nom = '';
$prenom = '';
$email = '';
$pass = '';
$alert = '';
$isEmailRepeat = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = 'SELECT * FROM users';
    $result = mysqli_query($conn, $sql);
    $users = mysqli_fetch_all($result, MYSQLI_ASSOC);
    if (isset($_POST['login'])) {
        $nom = trim($_POST['nom']);
        $prenom = trim($_POST['prenom']);
        $email = trim($_POST['email']);
        $pass = $_POST['pass'];

        if (empty($nom)) {
            $errorM['nom'] = 'LastName Required';
        }
        if (empty($prenom)) {
            $errorM['prenom'] = 'Name Required';
        }
        if (empty($email)) {
            $errorM['email'] = 'Email Required';
        }
        if (empty($pass)) {
            $errorM['pass'] = 'Password Required';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errorM['email'] = 'Email Is not valid!!';
        } else {
            foreach ($users as $user) {
                if ($user['email'] == $email) {
                    $isEmailRepeat = true;
                    $errorMe['general'] = "This Email alerdy used";
                    $message = $errorMe['general'];
                    $alert = "<div class='alert alert-danger alert-dismissible fade show mx-auto mt-3' style='width:500px; font-weight:bold;' role='alert'>
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                $message 
            </div>";
                }
            }
            if (!$isEmailRepeat) {
                $passHash = password_hash($pass, PASSWORD_DEFAULT);
                $sql = "INSERT INTO users(nom, prenom, email, pass) VALUES('$nom', '$prenom', '$email','$passHash')";
                $result = mysqli_query($conn, $sql);
                if ($result) {
                    header('Location: index.php');
                    $nom = '';
                    $prenom = '';
                    $email = '';
                    $pass = '';
                    exit();
                } else {
                    $errorMe['general'] = "There is an Error";
                    $message = $errorMe['general'];
                    $alert = "<div class='alert alert-danger alert-dismissible fade show mx-auto mt-3' style='width:500px; font-weight:bold;' role='alert'>
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                $message 
            </div>";
                }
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

<body class="bg-light">

    <div class="container">
        <form method='post' class="mt-5 w-50 mx-auto shadow" style="background-color: white; padding: 10px 20px; border-radius: 10px;">
            <h2 class="text-center mb-2">Register</h2>
            <div class="my-2">
                <?= $alert ?>
                <input type="text" name="nom" placeholder="Enter your LastName" class="form-control" value="<?= $nom ?>">
                <small class="text-danger"><?= $errorM['nom'] ?></small>
            </div>
            <div class="my-2">
                <input type="text" name="prenom" placeholder="Enter your Name" class="form-control" value="<?= $prenom ?>">
                <small class="text-danger"><?= $errorM['prenom'] ?></small>
            </div>
            <div class="my-2">
                <input type="text" name="email" placeholder="Enter your email" class="form-control" value="<?= $email ?>">
                <small class="text-danger"><?= $errorM['email'] ?></small>
            </div>
            <div class="my-2">
                <input type="password" name="pass" placeholder="Enter your password" class="form-control" value="<?= $pass ?>">
                <small class="text-danger"><?= $errorM['pass'] ?></small>
            </div>
            <div class="my-2">
                <button type="submit" class="btn btn-primary w-100" name="login">Create-Account</button>
            </div>
            <p>You already have account? <a href="index.php">Login-Now</a></p>
        </form>
    </div>
    <script type="module" src="bootstrap.js"></script>
</body>

</html>