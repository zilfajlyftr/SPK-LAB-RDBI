<?php
$page_title = 'Perhitungan WP - SPK RDBI';
require_once 'db.php';
require_once 'header.php';

// Ambil semua alternatif yang memiliki nilai lengkap
$stmt = $pdo->query("
    SELECT a.*, COUNT(n.id) as jumlah_nilai
    FROM alternatif a
    LEFT JOIN nilai n ON a.id = n.alternatif_id
    GROUP BY a.id
    HAVING jumlah_nilai = (SELECT COUNT(*) FROM kriteria)
    ORDER BY a.nama_alternatif
");
$alternatif_list = $stmt->fetchAll();

// Ambil semua kriteria
$stmt = $pdo->query("SELECT * FROM kriteria ORDER BY id");
$kriteria_list = $stmt->fetchAll();

// Hitung jumlah yang diterima (Top N)
$jumlah_diterima = $_POST['jumlah_diterima'] ?? 0;

// Ambil matriks nilai (Step 2 Data Preparation)
$matriks = [];
$stmtNilai = $pdo->query("SELECT * FROM nilai");
while ($row = $stmtNilai->fetch()) {
    $matriks[$row['alternatif_id']][$row['kriteria_id']] = $row['nilai'];
}
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4"><i class="fas fa-calculator me-2"></i>Perhitungan Metode Weighted Product</h2>
        
        <?php if (count($alternatif_list) == 0): ?>
            <div class="alert alert-warning" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Perhatian:</strong> Belum ada alternatif dengan nilai lengkap untuk semua kriteria. Silakan lengkapi data terlebih dahulu di menu <b>Kelola Alternatif</b>.
            </div>
        <?php else: ?>
            
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <form method="POST" class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label for="jumlah_diterima" class="form-label fw-bold">Jumlah Alternatif yang Diterima (Top N)</label>
                            <input type="number" class="form-control" id="jumlah_diterima" name="jumlah_diterima" 
                                   value="<?php echo $jumlah_diterima; ?>" min="0" max="<?php echo count($alternatif_list); ?>" required>
                            <small class="text-muted">Total alternatif: <?php echo count($alternatif_list); ?></small>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary" style="background-color: #4834d4; border: none;">
                                <i class="fas fa-sync me-2"></i>Perbarui Ranking
                            </button>
                        </div>
                        <div class="col-md-5 text-end">
                            <button type="button" class="btn btn-success" onclick="exportCSV()">
                                <i class="fas fa-file-csv me-2"></i>Export CSV
                            </button>
                            <button type="button" class="btn btn-danger" onclick="exportPDF()">
                                <i class="fas fa-file-pdf me-2"></i>Export PDF
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <?php
            // === STEP 1: Bobot Ternormalisasi ===
            $total_bobot = 0;
            foreach ($kriteria_list as $k) { $total_bobot += $k['bobot']; }
            
            $bobot_ternormalisasi = [];
            ?>
            
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header text-white" style="background-color: #6c5ce7;">
                    <h5 class="mb-0"><i class="fas fa-balance-scale me-2"></i>Step 1: Bobot Ternormalisasi</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Kriteria</th>
                                    <th>Tipe</th>
                                    <th>Bobot Asli</th>
                                    <th>Bobot Ternormalisasi (W)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($kriteria_list as $k): 
                                    $w_j = ($total_bobot > 0) ? ($k['bobot'] / $total_bobot) : 0;
                                    $bobot_ternormalisasi[$k['id']] = $w_j;
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($k['nama_kriteria']); ?></td>
                                    <td><span class="badge bg-<?php echo $k['tipe'] == 'benefit' ? 'success' : 'warning'; ?>"><?php echo ucfirst($k['tipe']); ?></span></td>
                                    <td><?php echo number_format($k['bobot'], 2); ?></td>
                                    <td class="fw-bold text-primary"><?php echo number_format($w_j, 4); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header text-white" style="background-color: #6c5ce7;">
                    <h5 class="mb-0"><i class="fas fa-table me-2"></i>Step 2: Matriks Keputusan (X)</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Alternatif</th>
                                    <th>NIM</th>
                                    <?php foreach ($kriteria_list as $k): ?>
                                        <th><?php echo htmlspecialchars($k['nama_kriteria']); ?></th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($alternatif_list as $alt): ?>
                                <tr>
                                    <td class="fw-bold"><?php echo htmlspecialchars($alt['nama_alternatif']); ?></td>
                                    <td><?php echo htmlspecialchars($alt['nim']); ?></td>
                                    <?php foreach ($kriteria_list as $k): ?>
                                        <td>
                                            <?php 
                                            // Menampilkan desimal asli agar tidak bulat
                                            echo isset($matriks[$alt['id']][$k['id']]) 
                                                ? floatval($matriks[$alt['id']][$k['id']]) 
                                                : '-'; 
                                            ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <?php
            // === STEP 3: Perhitungan Vektor S ===
            $vektor_s = [];
            $rumus_s = [];

            foreach ($alternatif_list as $alt) {
                $s = 1;
                $rumus = [];
                foreach ($kriteria_list as $k) {
                    $nilai = isset($matriks[$alt['id']][$k['id']]) ? floatval($matriks[$alt['id']][$k['id']]) : 1;
                    $w = $bobot_ternormalisasi[$k['id']];
                    
                    $pangkat = ($k['tipe'] == 'cost') ? -$w : $w;
                    $tanda_pangkat = ($k['tipe'] == 'cost') ? "-" : "";
                    
                    $s *= pow($nilai, $pangkat);
                    $rumus[] = "({$nilai}<sup>{$tanda_pangkat}" . number_format($w, 4) . "</sup>)";
                }
                $vektor_s[$alt['id']] = $s;
                $rumus_s[$alt['id']] = implode(' &times; ', $rumus);
            }
            ?>
            
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header text-white" style="background-color: #6c5ce7;">
                    <h5 class="mb-0"><i class="fas fa-calculator me-2"></i>Step 3: Perhitungan Vektor S</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th>Alternatif</th>
                                    <th>Proses Perhitungan (Rumus S)</th>
                                    <th>Nilai S<sub>i</sub></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($alternatif_list as $alt): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($alt['nama_alternatif']); ?></td>
                                    <td class="text-muted"><small><?php echo $rumus_s[$alt['id']]; ?></small></td>
                                    <td class="text-center fw-bold text-primary"><?php echo number_format($vektor_s[$alt['id']], 6); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <?php
            // === STEP 4: Perhitungan Vektor V ===
            $total_s = array_sum($vektor_s);
            $vektor_v = [];
            foreach ($alternatif_list as $alt) {
                $vektor_v[$alt['id']] = ($total_s > 0) ? ($vektor_s[$alt['id']] / $total_s) : 0;
            }
            ?>
            
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header text-white" style="background-color: #6c5ce7;">
                    <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Step 4: Perhitungan Vektor V</h5>
                </div>
                <div class="card-body">
                    <p class="mb-3">Total Seluruh Vektor S (&sum;S) = <b><?php echo number_format($total_s, 6); ?></b></p>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th>Alternatif</th>
                                    <th>Nilai Vektor S</th>
                                    <th>Nilai Vektor V (S<sub>i</sub> / &sum;S)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($alternatif_list as $alt): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($alt['nama_alternatif']); ?></td>
                                    <td class="text-center"><?php echo number_format($vektor_s[$alt['id']], 6); ?></td>
                                    <td class="text-center fw-bold text-success"><?php echo number_format($vektor_v[$alt['id']], 6); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <?php
            // === STEP 5: Ranking Final ===
            $ranking = [];
            foreach ($alternatif_list as $alt) {
                $ranking[] = [
                    'nama' => $alt['nama_alternatif'],
                    'nim' => $alt['nim'],
                    's' => $vektor_s[$alt['id']],
                    'v' => $vektor_v[$alt['id']]
                ];
            }
            usort($ranking, function($a, $b) { return $b['v'] <=> $a['v']; });
            ?>
            
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-trophy me-2"></i>Step 5: Ranking Final</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-success">
                                <tr class="text-center">
                                    <th>Rank</th>
                                    <th>Nama Alternatif</th>
                                    <th>NIM</th>
                                    <th>Nilai V</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $rank = 1;
                                foreach ($ranking as $r): 
                                    $diterima = ($jumlah_diterima > 0 && $rank <= $jumlah_diterima);
                                ?>
                                <tr class="<?php echo $diterima ? 'table-success' : ''; ?>">
                                    <td class="text-center fw-bold"><?php echo $rank++; ?></td>
                                    <td><?php echo htmlspecialchars($r['nama']); ?></td>
                                    <td class="text-center"><?php echo htmlspecialchars($r['nim']); ?></td>
                                    <td class="text-center fw-bold text-primary"><?php echo number_format($r['v'], 6); ?></td>
                                    <td class="text-center">
                                        <?php if ($diterima): ?>
                                            <span class="badge bg-success"><i class="fas fa-check-circle"></i> Diterima</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Tidak Diterima</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.31/jspdf.plugin.autotable.min.js"></script>
            <script>
            const rankingData = <?php echo json_encode($ranking); ?>;
            const jumlahDiterima = <?php echo $jumlah_diterima; ?>;
            
            function exportCSV() {
                let csv = 'Rank,Nama Alternatif,NIM,Nilai S,Nilai V,Keterangan\n';
                rankingData.forEach((r, index) => {
                    const rank = index + 1;
                    const ket = (jumlahDiterima > 0 && rank <= jumlahDiterima) ? 'Diterima' : 'Tidak Diterima';
                    csv += `${rank},"${r.nama}",${r.nim},${r.s.toFixed(6)},${r.v.toFixed(6)},${ket}\n`;
                });
                const blob = new Blob([csv], { type: 'text/csv' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'ranking_spk_rdbi.csv';
                a.click();
            }
            
            function exportPDF() {
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF();
                doc.text('Hasil Ranking SPK RDBI - Metode WP', 105, 15, { align: 'center' });
                const tableData = rankingData.map((r, index) => [
                    index + 1, r.nama, r.nim, r.v.toFixed(6),
                    (jumlahDiterima > 0 && (index + 1) <= jumlahDiterima) ? 'Diterima' : 'Tidak Diterima'
                ]);
                doc.autoTable({
                    startY: 25,
                    head: [['Rank', 'Nama', 'NIM', 'Nilai V', 'Keterangan']],
                    body: tableData,
                });
                doc.save('ranking_spk_rdbi.pdf');
            }
            </script>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'footer.php'; ?>