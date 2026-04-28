<?php

    include "db.php";

    $sql = $connection->query("SELECT * FROM userr");

    echo "<table border='1'>";

    echo "<tr><th>ID</th><th>Name</th><th>Email</th></tr>";

    while( $row = $sql->fetch_assoc()){
        echo "<tr>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . $row["name"] . "</td>";
        echo "<td>". $row["email"] . "</td>";
        echo "</tr>";
    }
?>

