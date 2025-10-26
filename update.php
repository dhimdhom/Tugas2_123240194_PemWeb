<?php
require_once 'koneksi.php';

function esc($s) {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $nama = $_POST['nama'] ?? '';
    $alasan = $_POST['alasan'] ?? '';
    $tahun = $_POST['tahun'] ?? '';
    $pemain = $_POST['pemain'] ?? '';
    $pesan = $_POST['pesan'] ?? '';
    $jenis = '';
    if (!empty($_POST['jenis']) && is_array($_POST['jenis'])) {
        $jenis = implode(', ', $_POST['jenis']);
    }

    $stmt = $conn->prepare("UPDATE dukungan SET nama = ?, alasan = ?, tahun = ?, pemain_favorit = ?, jenis_dukung = ?, pesan = ? WHERE id = ?");
    $stmt->bind_param("ssssssi", $nama, $alasan, $tahun, $pemain, $jenis, $pesan, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: aksi.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: aksi.php");
    exit;
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM dukungan WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

if (!$row) {
    echo "Data tidak ditemukan.";
    exit;
}

// jenis array
$jenisArray = array_map('trim', explode(',', $row['jenis_dukung']));
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Update Dukungan - PSIM</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="psim.css">
</head>
<body>
<nav class="navbar navbar-dark" style="background:#001122;">
  <div class="container">
    <a class="navbar-brand" href="aksi.php">PSIM Yogyakarta</a>
    <a class="btn btn-outline-light btn-sm" href="aksi.php">Kembali</a>
  </div>
</nav>

<div class="container my-4">
  <div class="card shadow-sm">
    <div class="card-body">
      <h4 class="card-title">Update Dukungan</h4>

      <form method="post" action="update.php">
        <input type="hidden" name="id" value="<?= esc($row['id']); ?>">
        <div class="mb-3">
          <label class="form-label">Nama</label>
          <input type="text" name="nama" class="form-control" value="<?= esc($row['nama']); ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Alasan</label>
          <textarea name="alasan" class="form-control" rows="2" required><?= esc($row['alasan']); ?></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Sejak kapan</label>
          <select name="tahun" class="form-select">
            <?php
            $opts = ['2023-2025','2020-2022','2016-2019','Sebelum 2015'];
            foreach ($opts as $o) {
                $sel = $row['tahun'] === $o ? 'selected' : '';
                echo "<option value=\"".esc($o)."\" $sel>".esc($o)."</option>";
            }
            ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Pemain Favorit</label>
          <input type="text" name="pemain" class="form-control" value="<?= esc($row['pemain_favorit']); ?>">
        </div>

        <div class="mb-3">
          <label class="form-label d-block">Jenis dukungan</label>
          <?php
          $allJenis = ["Datang ke Stadion","Beli Merchandise","Ikut Komunitas Suporter","Dukung di Media Sosial"];
          foreach ($allJenis as $j) {
              $checked = in_array($j, $jenisArray) ? 'checked' : '';
              echo '<div class="form-check">
                      <input class="form-check-input" type="checkbox" name="jenis[]" value="'.esc($j).'" '.$checked.'>
                      <label class="form-check-label">'.esc($j).'</label>
                    </div>';
          }
          ?>
        </div>

        <div class="mb-3">
          <label class="form-label">Pesan</label>
          <textarea name="pesan" class="form-control" rows="3"><?= esc($row['pesan']); ?></textarea>
        </div>

        <div class="d-flex gap-2">
          <button class="btn btn-success" type="submit">Simpan Perubahan</button>
          <a href="aksi.php" class="btn btn-secondary">Batal</a>
        </div>
      </form>

    </div>
  </div>
</div>

<footer class="text-center py-3" style="background:#003366; color:white;">
  Copyright © 2025 - Laskar Mataram
</footer>
</body>
</html>
