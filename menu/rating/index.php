<?php
require_once __DIR__ . '/../../models/Rating.php';

$ratingModel = new Rating();

// Proses hapus jika ada parameter
if (isset($_GET['hapus'])) {
    $hapus = $ratingModel->delete($_GET['hapus']);
    echo "<script>
            alert('{$hapus['message']}');
            window.location.href = '?page=rating';
          </script>";
    exit;
}

// Ambil semua data rating
$ratings = $ratingModel->getAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Rating</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container-fluid">
        <h2 class="text-start my-3 py-2">Daftar Rating :</h2>
        <div class="d-flex justify-content-start">
            <a href="?page=tambah_rating" class="btn btn-primary mb-3">Tambah Rating</a>
        </div>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Rating</th>
                    <th>Presentase Bonus</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($ratings)): ?>
                    <?php foreach ($ratings as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['rating']) ?></td>
                            <td><?= htmlspecialchars($row['presentase_bonus']) ?></td>
                            <td>
                                <a href="?page=detail_rating&id=<?= $row['id_rating'] ?>" class="btn btn-primary btn-sm">Detail</a>
                                <a href="?page=edit_rating&id=<?= $row['id_rating'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="?page=rating&hapus=<?= $row['id_rating'] ?>" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center">Belum ada data rating</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>

</html>