<!-- 2572043 - Armando Clarence Chen -->
<?php 
include_once "config.php";

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

if (isset($_POST['btnSubmit'])){
    $judul        = filter_input(INPUT_POST, "judul", FILTER_SANITIZE_SPECIAL_CHARS);
    $penulis      = filter_input(INPUT_POST, "penulis", FILTER_SANITIZE_SPECIAL_CHARS);
    $penerbit     = filter_input(INPUT_POST, "penerbit", FILTER_SANITIZE_SPECIAL_CHARS);
    $tahun_terbit = filter_input(INPUT_POST, "tahun_terbit", FILTER_VALIDATE_INT);
    $stok         = filter_input(INPUT_POST, "stok", FILTER_VALIDATE_INT);

    // Always validate that the data is not false/null before proceeding
    if ($judul && $penulis && $penerbit && $tahun_terbit !== false && $stok !== false) {
        // Proceed to database query
        $sql = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, stok) VALUES (:judul, :penulis, :penerbit, :tahun_terbit, :stok)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            'judul' => $judul,
            'penulis' => $penulis,
            'penerbit' => $penerbit,
            'tahun_terbit' => $tahun_terbit,
            'stok' => $stok
        ]);
        $msg = "New record created successfully";
        header("Location: Tugas2_2572043.php?msg=".$msg);
        exit();
    } else {
        // Handle error: User didn't fill out the form correctly
        echo "Invalid input detected.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan - 2572043</title>
    <style>
        .flex {
            display: flex;
            flex-direction: column;
            align-items: start;
        }
        table {
            border-collapse: collapse;
        }
        tr,td,th {
            border: 1px solid black;
        }
    </style>
</head>
<body>
<h2>Tambah Buku</h2>
<form action="" method="post">
    <div class="flex">
        <label for="judul">Judul</label>
        <input type="text" id="judul" name="judul">
    </div>
    <div class="flex">
        <label for="penulis">Penulis</label>
        <input type="text" id="penulis" name="penulis">
    </div>
    <div class="flex">
        <label for="penerbit">Penerbit</label>
        <input type="text" id="penerbit" name="penerbit">
    </div>
    <div class="flex">
        <label for="tahun_terbit">Tahun Terbit</label>
        <input type="number" id="tahun_terbit" name="tahun_terbit">
    </div>
    <div class="flex">
        <label for="stok">Stok</label>
        <input type="number" id="stok" name="stok">
    </div>
    <button type="submit" name="btnSubmit">Simpan</button>
</form>
<form action="" method="get">
    <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>">
</form>
<hr>
<h2>Daftar Buku</h2>
<?php
    if ($keyword != '') {
        $sql = "SELECT * FROM buku WHERE judul LIKE :keyword";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':keyword', "%$keyword%", PDO::PARAM_STR);
        $stmt->execute();
    } 
    else{
        $sql = "SELECT * FROM buku";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
    }
    if ($stmt->rowCount() > 0) {
        echo "<table><tr><th>No</th><th>Judul</th><th>Penulis</th><th>Penerbit</th><th>Tahun</th><th>Stok</th></tr>";
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['judul'] . "</td>";
            echo "<td>" . $row['penulis'] . "</td>";
            echo "<td>" . $row['penerbit'] . "</td>";
            echo "<td>" . $row['tahun_terbit'] . "</td>";
            echo "<td>" . $row['stok'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        unset($result);
    } else {
        echo "No records found.";
    }
    $conn = null;
?>
</body>
</html>