<?php
// form.php
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Form Dukungan - PSIM</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="psim.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark" style="background:#001122;">
  <div class="container">
    <a class="navbar-brand" href="form.php">PSIM Yogyakarta</a>
    <div>
      <a class="btn btn-outline-light btn-sm me-2" href="aksi.php">Lihat Data</a>
      <a class="btn btn-outline-light btn-sm" href="update.php">Update (contoh)</a>
    </div>
  </div>
</nav>

<div class="container my-4">
  <div class="card shadow-sm">
    <div class="card-body">
      <h4 class="card-title text-primary">Form Dukungan untuk PSIM</h4>
      <p class="text-muted">Isi data di bawah ini untuk mendukung Laskar Mataram.</p>

      <div class="mb-3">
        <label class="form-label">Pilih Method Pengiriman:</label><br>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="sendMethod" id="methodPost" value="post" checked>
          <label class="form-check-label" for="methodPost">POST</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="sendMethod" id="methodGet" value="get">
          <label class="form-check-label" for="methodGet">GET</label>
        </div>
      </div>

      <form id="dukunganForm" action="aksi.php" method="post" onsubmit="return validateForm();">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Nama <span class="text-danger">*</span></label>
            <input type="text" name="nama" id="nama" class="form-control" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Sejak kapan mendukung PSIM</label>
            <select name="tahun" class="form-select">
              <option value="2023-2025">2023-2025</option>
              <option value="2020-2022">2020-2022</option>
              <option value="2016-2019">2016-2019</option>
              <option value="Sebelum 2015">Sebelum 2015</option>
            </select>
          </div>

          <div class="col-12">
            <label class="form-label">Alasan mendukung PSIM <span class="text-danger">*</span></label>
            <textarea name="alasan" id="alasan" class="form-control" rows="2" required></textarea>
          </div>

          <div class="col-md-6">
            <label class="form-label">Pemain favorit</label>
            <input type="text" name="pemain" class="form-control">
          </div>

          <div class="col-md-6">
            <label class="form-label d-block">Jenis dukungan</label>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="jenis[]" value="Datang ke Stadion" id="j1">
              <label class="form-check-label" for="j1">Datang ke Stadion</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="jenis[]" value="Beli Merchandise" id="j2">
              <label class="form-check-label" for="j2">Beli Merchandise</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="jenis[]" value="Ikut Komunitas Suporter" id="j3">
              <label class="form-check-label" for="j3">Ikut Komunitas Suporter</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="jenis[]" value="Dukung di Media Sosial" id="j4">
              <label class="form-check-label" for="j4">Dukung di Media Sosial</label>
            </div>
          </div>

          <div class="col-12">
            <label class="form-label">Pesan untuk Tim & Suporter</label>
            <textarea name="pesan" class="form-control" rows="3"></textarea>
          </div>

          <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Kirim Dukungan</button>
            <button type="reset" class="btn btn-secondary">Reset</button>
            <a href="aksi.php" class="btn btn-outline-primary ms-auto">Lihat Semua Dukungan</a>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<footer class="text-center py-3" style="background:#003366; color:white;">
  Copyright © 2025 - Laskar Mataram
</footer>

<script>
  document.querySelectorAll('input[name="sendMethod"]').forEach(r => {
    r.addEventListener('change', function() {
      document.getElementById('dukunganForm').method = this.value;
    });
  });

  function validateForm() {
    const nama = document.getElementById('nama').value.trim();
    const alasan = document.getElementById('alasan').value.trim();
    if (!nama || !alasan) {
      alert("Nama dan Alasan wajib diisi.");
      return false;
    }
    return true;
  }
</script>
</body>
</html>