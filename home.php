<?php
$page_title = 'Dashboard - SPK RDBI';
// PERBAIKAN: Semua file ada di folder yang sama, hapus ../
require_once 'db.php';
require_once 'header.php';

// Hitung jumlah kriteria
$stmt = $pdo->query("SELECT COUNT(*) as total FROM kriteria");
$total_kriteria = $stmt->fetch()['total'];

// Hitung jumlah alternatif
$stmt = $pdo->query("SELECT COUNT(*) as total FROM alternatif");
$total_alternatif = $stmt->fetch()['total'];

// Ambil data kriteria untuk tabel ringkasan
$stmt = $pdo->query("SELECT * FROM kriteria ORDER BY id");
$kriteria_list = $stmt->fetchAll();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h2>
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title" style="color: #4834d4;">Selamat Datang di Sistem Penunjang Keputusan</h5>
                <p class="card-text">Sistem Penunjang Keputusan untuk Seleksi Asisten KK RDBI Jurusan Sistem Informasi Universitas Andalas menggunakan Metode <strong>Weighted Product (WP)</strong>.</p>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100 card-stat" style="border-left: 5px solid #6c5ce7;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Kriteria</h6>
                        <h2 class="mb-0 fw-bold" style="color: #4834d4;"><?php echo $total_kriteria; ?></h2>
                    </div>
                    <div class="icon-box" style="background-color: #6c5ce7; width: 60px; height: 60px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-list-check fa-2x text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100 card-stat" style="border-left: 5px solid #a29bfe;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Alternatif</h6>
                        <h2 class="mb-0 fw-bold" style="color: #4834d4;"><?php echo $total_alternatif; ?></h2>
                    </div>
                    <div class="icon-box" style="background-color: #a29bfe; width: 60px; height: 60px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-users fa-2x text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-table me-2"></i>Ringkasan Kriteria & Bobot</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead style="background-color: #6c5ce7; color: white;">
                            <tr>
                                <th>No</th>
                                <th>Nama Kriteria</th>
                                <th>Bobot</th>
                                <th>Tipe</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            $total_bobot = 0;
                            foreach ($kriteria_list as $k): 
                                $total_bobot += $k['bobot'];
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($k['nama_kriteria']); ?></td>
                                <td><?php echo number_format($k['bobot'], 2); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $k['tipe'] == 'benefit' ? 'success' : 'warning'; ?>">
                                        <?php echo ucfirst($k['tipe']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="2" class="text-end">Total Bobot:</th>
                                <th><?php echo number_format($total_bobot, 2); ?></th>
                                <th>
                                    <?php if (abs($total_bobot - 1.0) < 0.001): ?>
                                        <span class="badge bg-success"><i class="fas fa-check"></i> Valid</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger"><i class="fas fa-times"></i> Harus 1.00</span>
                                    <?php endif; ?>
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<hr class="my-5">

<div class="row mb-5">
    <div class="col-12 text-center mb-4">
        <h3 class="fw-bold" style="color: #4834d4;">Tim Pengembang</h3>
        <p class="text-muted">Kelompok 5 - Sistem Penunjang Keputusan</p>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm text-center h-100 team-card">
            <div class="card-body">
                <div class="mb-3 mx-auto">
                    <img src="img/feb.jpeg" class="rounded-circle img-thumbnail shadow-sm" style="width: 120px; height: 120px; object-fit: cover;" alt="Zilfa">
                </div>
                <h5 class="fw-bold mb-1" style="color: #4834d4;">Febiola Ramli</h5>
                <p class="text-muted small">NIM: 2411521008</p>
                <span class="badge bg-soft-purple text-primary">Sistem Informasi</span>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm text-center h-100 team-card">
            <div class="card-body">
                <div class="mb-3 mx-auto">
                    <img src="img/jip.jpeg" class="rounded-circle img-thumbnail shadow-sm" style="width: 120px; height: 120px; object-fit: cover;" alt="Anggota 2">
                </div>
                <h5 class="fw-bold mb-1" style="color: #4834d4;">Zilfa Julyafitri</h5>
                <p class="text-muted small">NIM: 2411521013</p>
                <span class="badge bg-soft-purple text-primary">Sistem Informasi</span>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm text-center h-100 team-card">
            <div class="card-body">
                <div class="mb-3 mx-auto">
                    <img src="img/JJ.jpeg" class="rounded-circle img-thumbnail shadow-sm" style="width: 120px; height: 120px; object-fit: cover;" alt="Anggota 3">
                </div>
                <h5 class="fw-bold mb-1" style="color: #4834d4;">Dwigo Fajar Briliano</h5>
                <p class="text-muted small">NIM: 2411521014</p>
                <span class="badge bg-soft-purple text-primary">Sistem Informasi</span>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm text-center h-100 team-card">
            <div class="card-body">
                <div class="mb-3 mx-auto">
                    <img src="img/nes.jpeg" class="rounded-circle img-thumbnail shadow-sm" style="width: 120px; height: 120px; object-fit: cover;" alt="Anggota 4">
                </div>
                <h5 class="fw-bold mb-1" style="color: #4834d4;">Vanesa Gociardi</h5>
                <p class="text-muted small">NIM: 2411522032</p>
                <span class="badge bg-soft-purple text-primary">Sistem Informasi</span>
            </div>
        </div>
    </div>
</div>
<?php 
// PERBAIKAN: Hapus ../
require_once 'footer.php'; 
?>