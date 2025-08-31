<?php
require 'config/koneksi.php';

function getAllMahasiswa() {
    global $conn;
    $hasil = [];
    $data = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY id ASC");
    while ($d = mysqli_fetch_assoc($data)) {
        $hasil[] = $d;
    }
    return $hasil;
}

function getMahasiswaById($id) {
    global $conn;
    $id = intval($id);
    $data = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$id LIMIT 1");
    return mysqli_fetch_assoc($data);
}

function tambahMahasiswa($nim, $nama, $umur, $jenis_kelamin) {
    global $conn;
    $sql = "INSERT INTO mahasiswa (nim, nama, umur, jenis_kelamin) 
            VALUES ('$nim','$nama','$umur','$jenis_kelamin')";
    return mysqli_query($conn, $sql);
}

function updateMahasiswa($id, $nim, $nama, $umur, $jenis_kelamin) {
    global $conn;
    $id = intval($id);
    $sql = "UPDATE mahasiswa SET nim='$nim', nama='$nama', umur='$umur', jenis_kelamin='$jenis_kelamin' 
            WHERE id=$id";
    return mysqli_query($conn, $sql);
}


function hapusMahasiswa($id) {
    global $conn;
    $id = intval($id);
    $sql = "DELETE FROM mahasiswa WHERE id=$id";
    return mysqli_query($conn, $sql);
}
?>
