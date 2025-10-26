<?php
require_once 'koneksi.php';

function esc($str) {
    return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'GET') {
    $data = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;

    if (!empty($data['nama']) && !empty($data['alasan'])) {
        $nama = $data['nama'];
        $alasan = $data['alasan'];
        $tahun = $data['tahun'] ?? '';
        $pemain = $data['pemain'] ?? '';
        $pesan = $data['pesan'] ?? '';

        $jenis = '';
        if (!empty($data['jenis']) && is_array($data['jenis'])) {
            $jenis = implode(', ', $data['jenis']);
        }

        $stmt = $conn->prepare("INSERT INTO dukungan (nama, alasan, tahun, pemain_favorit, jenis_dukung, pesan, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("ssssss", $nama, $alasan, $tahun, $pemain, $jenis, $pesan);
        $stmt->execute();
        $stmt->close();

        header("Location: aksi.php");
        exit;
    }
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $del = $conn->prepare("DELETE FROM dukungan WHERE id = ?");
    $del->bind_param("i", $id);
    $del->execute();
    $del->close();
    header("Location: aksi.php");
    exit;
}

$result = $conn->query("SELECT * FROM dukungan ORDER BY created_at DESC");
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Data Dukungan - PSIM</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="psim.css">
</head>
<body>
<nav class="navbar navbar-dark" style="background:#001122;">
  <div class="container">
    <a class="navbar-brand" href="form.php">PSIM Yogyakarta</a>
    <a class="btn btn-outline-light btn-sm" href="form.php">Tambah Dukungan</a>
  </div>
</nav>

<div class="container my-4">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Data Dukungan Suporter</h4>
      <p class="text-muted">Tabel berisi data yang masuk dari form.</p>

      <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
          <thead class="table-dark">
            <tr>
              <th>#</th>
              <th>Nama</th>
              <th>Alasan</th>
              <th>Sejak</th>
              <th>Pemain Favorit</th>
              <th>Jenis Dukungan</th>
              <th>Pesan</th>
              <th>Waktu</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $i=1; while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $i++; ?></td>
                <td><?= esc($row['nama']); ?></td>
                <td><?= esc($row['alasan']); ?></td>
                <td><?= esc($row['tahun']); ?></td>
                <td><?= esc($row['pemain_favorit']); ?></td>
                <td><?= esc($row['jenis_dukung']); ?></td>
                <td><?= esc($row['pesan']); ?></td>
                <td><?= esc($row['created_at']); ?></td>
                <td style="min-width:150px;">
                  <a href="update.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                  <a href="aksi.php?delete=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?');">Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
            <?php if ($result->num_rows == 0): ?>
              <tr><td colspan="9" class="text-center">Belum ada data.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>

<footer class="text-center py-3" style="background:#003366; color:white;">
  Copyright © 2025 - Laskar Mataram
</footer>
</body>
</html>
