<!-- 2572043 - Armando Clarence Chen -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas1 - 2572043</title>
</head>
<body>
<?php 
    $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
?>
<form action="" method="get">
    <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>">
</form>    
<?php
include_once "connection.php";
try {
    if ($conn == ""){
        exit;
    }
    if ($keyword != '') {
    $sql = "SELECT id, firstname, lastname FROM pengguna WHERE firstname LIKE :keyword";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':keyword', "%$keyword%", PDO::PARAM_STR);
    $stmt->execute();
    } else {
        $sql = "SELECT * FROM pengguna";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
    }
    if ($stmt->rowCount() > 0) {
        echo "<table><tr><th>ID</th><th>Firstname</th><th>Lastname</th></tr>";
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['firstname'] . "</td>";
            echo "<td>" . $row['lastname'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        unset($result);
    } else {
        echo "No records found.";
    }
} catch (PDOException $e){
    echo "Failed: " . $e->getMessage();
}
?>
</body>
</html>