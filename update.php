<?php
    include "db.php";

    if(isset($_POST["update"])){
        $id = $_POST["id"];
        $name = $_POST["name"];

        $sql = "UPDATE userr SET name='$name' WHERE id=$id";
        if($connection->query($sql)){
            echo "Data updated successfully.";
        }
        else{
            echo "Error: " . $connection->error;
        }
    }

?>

<form action="" method="post">
    User ID to update: <input type="number" name="id" required><br><br>
    New Name: <input type="text" name="name" required><br><br>
    <input type="submit" name="update" value="update">
</form>