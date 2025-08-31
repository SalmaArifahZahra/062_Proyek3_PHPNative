<?php
require 'controller/MahasiswaController.php';
$controller = new MahasiswaController();
$action = $_GET['action'] ?? null;
$id = $_GET['id'] ?? null;

if ($action === 'tambah') {
    $controller->tambah();
    exit;
} elseif ($action === 'edit' && $id) {
    $controller->edit($id);
    exit;
} elseif ($action === 'delete' && $id) {
    $controller->delete($id);
    exit;
}

$data = $controller->index();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Data Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h2 class="text-center mb-4">Data Mahasiswa</h2>

  <?php if(isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?= htmlspecialchars($_GET['msg']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <div class="mb-3">
    <a href="index.php?action=tambah" class="btn btn-primary">+ Tambah Data Mahasiswa</a>
  </div>

  <table class="table table-bordered text-center">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Umur</th>
        <th>Jenis Kelamin</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
    <?php 
    $data = getAllMahasiswa(); 
    foreach($data as $row): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['nim'] ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['umur'] ?></td>
        <td><?= $row['jenis_kelamin'] ?></td>
        <td>
          <a href="index.php?action=edit&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
          <a href="index.php?action=delete&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
