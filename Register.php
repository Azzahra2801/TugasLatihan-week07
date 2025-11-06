<?php
require_once 'config.php';
require_once 'Kendaraan.php';

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kode']);
    $nama = trim($_POST['nama']);
    $jenis = $_POST['jenis'];
    $bahan_bakar = $_POST['bahan_bakar'] ?? null;
    $kapasitas_mesin = $_POST['kapasitas_mesin'] ?? null;

    if ($jenis === 'Mobil') {
        $kendaraan = new Mobil($kode, $nama, $bahan_bakar);
    } else {
        $kendaraan = new Motor($kode, $nama, $kapasitas_mesin);
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO kendaraan (kode, nama, jenis, bahan_bakar, kapasitas_mesin, status_parkir)
            VALUES (:kode, :nama, :jenis, :bahan_bakar, :kapasitas_mesin, :status_parkir)
        ");

        $stmt->execute([
            ':kode' => $kode,
            ':nama' => $nama,
            ':jenis' => $jenis,
            ':bahan_bakar' => $bahan_bakar,
            ':kapasitas_mesin' => $kapasitas_mesin,
            ':status_parkir' => $kendaraan->getStatusParkir()
        ]);

        $success = "Data kendaraan berhasil disimpan!";
    } catch (PDOException $e) {
        $error = "Gagal menyimpan data: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Registrasi Kendaraan</title>
<style>
body {font-family: Arial; background-color: #f7f7f7; margin: 30px;}
.container {background: #fff; padding: 20px; border-radius: 8px; width: 400px; margin: auto; box-shadow: 0 2px 6px rgba(0,0,0,0.1);}
input, select {width: 100%; padding: 8px; margin-top: 5px;}
button {margin-top: 15px; padding: 10px; width: 100%; background: #007bff; color: #fff; border: none; border-radius: 5px;}
.success {color: green;}
.error {color: red;}
</style>
<script>
function toggleInput() {
    const jenis = document.getElementById('jenis').value;
    document.getElementById('bahan_bakar_group').style.display = (jenis === 'Mobil') ? 'block' : 'none';
    document.getElementById('kapasitas_mesin_group').style.display = (jenis === 'Motor') ? 'block' : 'none';
}
</script>
</head>
<body>
<div class="container">
    <h2>Form Registrasi Kendaraan</h2>
    <?php if ($success) echo "<p class='success'>$success</p>"; ?>
    <?php if ($error) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <label>Kode Kendaraan</label>
        <input type="text" name="kode" required>

        <label>Nama Kendaraan</label>
        <input type="text" name="nama" required>

        <label>Jenis Kendaraan</label>
        <select name="jenis" id="jenis" onchange="toggleInput()" required>
            <option value="">-- Pilih Jenis --</option>
            <option value="Mobil">Mobil</option>
            <option value="Motor">Motor</option>
        </select>

        <div id="bahan_bakar_group" style="display:none;">
            <label>Jenis Bahan Bakar</label>
            <input type="text" name="bahan_bakar" placeholder="Bensin / Listrik / Solar">
        </div>

        <div id="kapasitas_mesin_group" style="display:none;">
            <label>Kapasitas Mesin (cc)</label>
            <input type="number" name="kapasitas_mesin">
        </div>

        <button type="submit">Simpan</button>
    </form>
</div>
</body>
</html>