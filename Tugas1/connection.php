<?php
    $servername = "localhost";
    $password = "";
    $dbname = "mydb_webdas";
    $username = "root";
    
    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "connection succesfully"; 
    } catch (PDOException $e) {
        echo "Failed: " . $e->getMessage();
    }
?>