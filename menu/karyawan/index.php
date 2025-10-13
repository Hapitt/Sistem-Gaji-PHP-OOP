<?php
require_once __DIR__ . '/../../models/karyawan.php';


$karyawan = new Karyawan();
$result = $karyawan->getAll(); // Memastikan variabel $result terisi dengan data karyawan

// Menambahkan logika untuk menghapus data jika ada parameter 'hapus'
if (isset($_GET['hapus'])) {
    $id_karyawan = $_GET['hapus'];
    $karyawan = new Karyawan();
    $deleteResult = $karyawan->delete($id_karyawan);

    // Menangani hasil penghapusan
    if ($deleteResult) {
        echo "<script>alert('Karyawan berhasil dihapus');</script>";
        echo "<script>window.location.href = '?page=karyawan';</script>"; // Redirect setelah menghapus
    } else {
        echo "<script>alert('Terjadi kesalahan saat menghapus karyawan');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
 <div class="container-fluid">
    <h2 class="text-start my-3 py-2">Daftar Karyawan : </h2>
    <div class="d-flex justify-content-start">
        <a href="?page=tambah_karyawan" class="btn btn-primary mb-3">Tambah Karyawan</a>
    </div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Divisi</th>
                <th>Jabatan</th>
                <th>Alamat</th>
                <th>Jenis Kelamin</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['divisi'] ?></td>
                    <td><?= $row['jabatan'] ?></td>
                    <td><?= $row['alamat'] ?></td>
                    <td><?= $row['jenis_kelamin'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td>
                        <a href="?page=detail_karyawan&id=<?= $row['id_karyawan'] ?>" class="btn btn-primary btn-sm">Detail</a>    
                        <a href="?page=edit_karyawan&id=<?= $row['id_karyawan'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="index.php?page=karyawan&hapus=<?= $row['id_karyawan'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>
