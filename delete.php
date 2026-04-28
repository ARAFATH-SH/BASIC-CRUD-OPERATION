<?php
    include "db.php";

    if(isset($_POST["delete"])){
        $id = $_POST["id"];
        $sql = "DELETE FROM userr WHERE id = $id";

        if($connection->query($sql)){
            echo "Data deleted successfully.";
        }
        else{
            echo "Error: " . $connection->error;
        }
    }
?>

<form action="" method="post">
    User ID to delete: <input type="number" name="id" required><br><br>
    <input type="submit" name="delete" value="Delete">
</form>