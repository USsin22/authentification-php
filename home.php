<?php
include 'conn.php';
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit();
}
if (!isset($_GET['id_user']) || $_GET['id_user'] != $_SESSION['id']) {
    header('Location: index.php');
    exit();
}
$id_user = $_SESSION["id"];
$sql = "SELECT * FROM users WHERE id=$id_user";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
$nom=htmlspecialchars($user['nom']);
$prenom=htmlspecialchars($user['prenom']);
$email=htmlspecialchars($user['email']);
$img=$user['img'];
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
  


    <div class="container mt-5">
        <div class="row mx-auto">
            <div class="col-md-12 w-100  h-50">
                <div class="top_Section mx-auto ">
                    <div class="d-flex align-items-center gap-3 mx-auto">
                        <div class="image">
                            <img src="<?= $img ?>" style="width: 50px; height: 50px;border-radius: 50%;">
                        </div>
                        <div class="profile">
                            <p>HI <?= $prenom ?> <?=$nom ?></p>
                            <small><?=$email ?></small>
                        </div>
                        <a href="logout.php?id=<?= $id_user ?>" class="btn btn-outline-danger">Log-out</a>
                    </div>
                   
                    
                </div>
            </div>
            
        </div>
    </div>
    






    <script src="bootstrap.js"></script>
</body>

</html>







<!-- <?php
include 'conn.php';
session_start();
if (isset($_SESSION['id'])) {
$prenom=$_SESSION['prenom'];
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
    <nav class="navbar navbar-expand-lg navbar-light bg-light p-2 shadow">
        <div class="container">
            <a class="navbar-brand" href="../src/home.php" style="color:rgb(50, 7, 131)">
                <h2>Ezio-Blog</h2>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="logout.php ?>" class="btn btn-outline-danger">Log-out</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        <div class="text-light p-4 rounded-2 shadow" style="background-color: rgba(50, 7, 131)">
            <h2 >Welcom <?= $prenom ?></h2>
        </div>
    </div>
    <script src="bootstrap.js"></script>
</body>

</html>-->
<?php 
}
else{
    header('Location: index.php');
}


if (isset($_SESSION['user'])) {
session_start();

}
?> 


<input type="file" >