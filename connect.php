<?php
    $db = mysqli_connect("localhost", "thetkyihtun", "Tokyo2048","basic_crud");
    if (!$db) {
        die("Connection failed: " . mysqli_connect_error());
    }
?>