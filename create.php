<?php

    include "db.php";

    if(isset($_POST["submit"])){
        $name = $_POST["name"];
        $email = $_POST["email"];

        $sql = "INSERT INTO userr (name, email) VALUES ('$name', '$email')";

        if($connection->query($sql)){
            echo "Data inserted successfully.";
        }
        else{
            echo "Error: ";
        }

    }

?>

<form action="" method="POST">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="text" name="email" required><br><br>
    <input type="submit" name="submit" value="Submit">
</form>