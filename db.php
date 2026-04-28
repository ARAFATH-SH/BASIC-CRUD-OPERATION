<?php
    $connection = new mysqli("localhost", "root", "", "final");
    if($connection->connect_error){
        die("Connection failed: " .$connection->connect_error);
    }
?>