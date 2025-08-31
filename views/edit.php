<?php
// $row sudah disiapkan controller
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h3>Edit Data Mahasiswa</h3>
  <form method="post" style="width:50vw; min-width:300px;">
    <div class="mb-3">
      <label class="form-label">NIM</label>
      <input type="text" class="form-control" name="nim" value="<?= htmlspecialchars($row['nim']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Nama</label>
      <input type="text" class="form-control" name="nama" value="<?= htmlspecialchars($row['nama']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Umur</label>
      <input type="number" class="form-control" name="umur" value="<?= htmlspecialchars($row['umur']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Jenis Kelamin</label><br>
      <input type="radio" name="jenis_kelamin" value="L" <?= $row['jenis_kelamin']==='L'?'checked':'' ?>> Laki-laki
      <input type="radio" name="jenis_kelamin" value="P" <?= $row['jenis_kelamin']==='P'?'checked':'' ?>> Perempuan
    </div>
    <button type="submit" class="btn btn-success" name="submit">Update</button>
    <a href="index.php" class="btn btn-danger">Cancel</a>
  </form>
</div>
</body>
</html>
