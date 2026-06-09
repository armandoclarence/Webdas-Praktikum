<!-- 2572043 - Armando Clarence Chen -->
<?php 
include_once "config.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FormPesan - 2572043</title>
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
<h2>Form Pesan</h2>
<form method="POST">
    <div class="flex">
        <label for="nama">Nama</label>
        <input type="text" id="nama" name="nama" placeholder="Nama Lengkap">
    </div>
    <div class="flex">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="email@contoh.com">
    </div>
    <div class="flex">
        <label for="pesan">Pesan</label>
        <textarea name="pesan" id="pesan" placeholder="Tulis pesanmu disini..."></textarea>
    </div>
    <button type="submit" name="btnSubmit">Kirim Pesan</button>
</form>
<hr>
<h2>Pesan Masuk</h2>

<?php
    if (isset($_POST['btnSubmit'])){
        $nama = filter_input(INPUT_POST, "nama");
        $email = filter_input(INPUT_POST, "email");
        $pesan = filter_input(INPUT_POST, "pesan");
        if ($nama == "" || $email == "" && $pesan == ""){
            echo "<p>Nama, Email, atau Pesan tidak boleh kosong</p>";
        }
        
        $email = filter_var($email, FILTER_VALIDATE_EMAIL);
        try {
            $sql = "INSERT INTO pesan (nama,email,pesan) VALUES (:nama,:email,:pesan)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                'nama' => $nama,
                'email' => $email,
                'pesan' => $pesan
            ]);
            $msg = "New record created successfully";
        } catch(PDOException $e){
            $msg = $sql . "<br>" . $e->getMessage();
        }
    }
    $sql = "SELECT * FROM pesan ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    if ($stmt->rowCount() > 0) {
        echo "<table><tr><th>#</th><th>Nama</th><th>Email</th><th>Pesan</th><th>Waktu</th></tr>";
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['nama'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "<td>" . $row['pesan'] . "</td>";
            echo "<td>" . $row['dikirim'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        unset($result);
    } else {
        echo "Belum ada pesan";
    }
$conn = null;
?>
</body>
</html>