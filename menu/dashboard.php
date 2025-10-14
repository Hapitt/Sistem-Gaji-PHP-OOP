<?php
require_once __DIR__ . '/../koneksi.php';

$db = new Database();
$conn = $db->getConnection();

// Hitung total karyawan
$totalKaryawan = $conn->query("SELECT COUNT(*) as total FROM karyawan")->fetch_assoc()['total'];

// Hitung total jabatan
$totalJabatan = $conn->query("SELECT COUNT(*) as total FROM jabatan")->fetch_assoc()['total'];

// Hitung total lembur (jam)
$totalLembur = $conn->query("SELECT SUM(lama_lembur) as total FROM gaji")->fetch_assoc()['total'];
$totalLembur = $totalLembur ? $totalLembur : 0;

// Hitung total gaji yang sudah dibayarkan
$totalGaji = $conn->query("SELECT SUM(total_pendapatan) as total FROM gaji")->fetch_assoc()['total'];
$totalGaji = $totalGaji ? $totalGaji : 0;

// Ambil 5 karyawan terbaru
$queryKaryawan = "
    SELECT k.id_karyawan, k.nama, k.divisi, j.jabatan, k.jenis_kelamin, k.status, k.created_at
    FROM karyawan k
    JOIN jabatan j ON k.id_jabatan = j.id_jabatan
    ORDER BY k.created_at DESC
    LIMIT 5
";
$karyawanTerbaru = $conn->query($queryKaryawan);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>
</head>

<body>
    <div class="container mt-5">
        <div class="row text-center g-4">
            <div class="col-md-3">
                <div class="card shadow p-3">
                    <i class="fas fa-users fa-3x text-primary"></i>
                    <h5 class="mt-3">Total Karyawan</h5>
                    <p class="fw-bold"><?= $totalKaryawan ?> Orang</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow p-3">
                    <i class="fas fa-briefcase fa-3x text-success"></i>
                    <h5 class="mt-3">Total Jabatan</h5>
                    <p class="fw-bold"><?= $totalJabatan ?> Jabatan</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow p-3">
                    <i class="fas fa-money-bill-wave fa-3x text-warning"></i>
                    <h5 class="mt-3">Total Gaji Dibayarkan</h5>
                    <p class="fw-bold">Rp <?= number_format($totalGaji, 0, ',', '.') ?></p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow p-3">
                    <i class="fas fa-clock fa-3x text-danger"></i>
                    <h5 class="mt-3">Total Lembur</h5>
                    <p class="fw-bold"><?= $totalLembur ?> Jam</p>
                </div>
            </div>
        </div>

        <div class="mt-5">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-user-clock me-2"></i>Karyawan Terbaru</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>Nama</th>
                                <th>Divisi</th>
                                <th>Jabatan</th>
                                <th>Jenis Kelamin</th>
                                <th>Status</th>
                                <th>Tanggal Ditambahkan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($karyawanTerbaru->num_rows > 0): ?>
                                <?php while ($row = $karyawanTerbaru->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['nama']) ?></td>
                                        <td><?= htmlspecialchars($row['divisi']) ?></td>
                                        <td><?= htmlspecialchars($row['jabatan']) ?></td>
                                        <td><?= htmlspecialchars($row['jenis_kelamin']) ?></td>
                                        <td><?= htmlspecialchars($row['status']) ?></td>
                                        <td><?= date('d-m-Y', strtotime($row['created_at'])) ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Belum ada data karyawan</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <a href="?page=karyawan" class="btn btn-primary btn-sm">Lihat Semua Karyawan</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>