<?php
require 'models/Mahasiswa.php';

class MahasiswaController {

    public function index() {
        $data = getAllMahasiswa();
        return $data;
    }

    public function tambah() {
        if (isset($_POST['submit'])) {
            tambahMahasiswa($_POST['nim'], $_POST['nama'], $_POST['umur'], $_POST['jenis_kelamin']);
            header("Location: index.php");

        }
        include 'views/tambah.php'; 
    }

    public function edit($id) {
        $row = getMahasiswaById($id);
        if (!$row) {
            header("Location: index.php");
        }

        if (isset($_POST['submit'])) {
            updateMahasiswa($id, $_POST['nim'], $_POST['nama'], $_POST['umur'], $_POST['jenis_kelamin']);
            header("Location: index.php");
        }
        include 'views/edit.php'; 
    }

    public function delete($id) {
        hapusMahasiswa($id);
        header("Location: index.php");
    }
}
?>