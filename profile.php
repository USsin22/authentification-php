
<?php 
include "conn.php";


session_start();
if (!isset($_SESSION['user'])) {
    header("index.php");

}
 

$id =$_SESSION["user"]["id"];
if (isset($_POST['submit'])) {
    
    $src = $_FILES["img"]["imp_name"];
    $des= $_FILES['img']["name"];
    move_uploaded_file($src,$des);
    $sql ="update users set img ='$des 'where id='$id' " ;
}

?> 


<input type="file" >
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    
</body>
</html>