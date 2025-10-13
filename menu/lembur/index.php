<?php
require_once __DIR__ . '/../../models/Lembur.php';

$lemburModel = new Lembur();

// 1) Hapus jika diminta
if (isset($_GET['hapus'])) {
  $res = $lemburModel->delete((int)$_GET['hapus']);
  echo "<script>
            alert('{$res['message']}');
            window.location.href='?page=lembur';
          </script>";
  exit;
}

$lemburs = $lemburModel->getAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Lembur</title>
</head>

<body>
  <div class="container-fluid">
    <h2 class="text-start my-3 py-2">Daftar Lembur :</h2>
    <div class="d-flex justify-content-start">
      <a href="?page=tambah_lembur" class="btn btn-primary mb-3">Tambah Lembur</a>
    </div>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Tarif</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($lemburs as $row): ?>
          <tr>
            <td>Rp<?= number_format($row['tarif'], 0, ',', '.') ?></td>
            <td>
              <a href="?page=detail_lembur&id=<?= $row['id_lembur'] ?>" class="btn btn-primary btn-sm">Detail</a>
              <a href="?page=edit_lembur&id=<?= $row['id_lembur'] ?>" class="btn btn-warning btn-sm">Edit</a>
              <a href="?page=lembur&hapus=<?= $row['id_lembur'] ?>"
                class="btn btn-danger btn-sm"
                onclick="return confirm('Yakin ingin menghapus tarif lembur Rp<?= number_format($row['tarif'], 0, ',', '.') ?>?')">
                Hapus
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>

</html>