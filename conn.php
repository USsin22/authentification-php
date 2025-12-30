<?php
    try{
        $conn=mysqli_connect('localhost', 'root', '', 'authentification');
    }catch(mysqli_sql_exception){
        echo 'Error';
    }
