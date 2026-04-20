<?php
$page_title = 'Kelola Kriteria - SPK RDBI';
require_once 'db.php';
require_once 'header.php';

// Ambil semua data kriteria dari database
$stmt = $pdo->query("SELECT * FROM kriteria ORDER BY id ASC");
$kriteria_list = $stmt->fetchAll();
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold" style="color: #4834d4;"><i class="fas fa-list-check me-2"></i>Kelola Kriteria</h2>
            <button type="button" class="btn btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fas fa-plus me-2"></i>Tambah Kriteria
            </button>
        </div>
        
        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'success'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>Perubahan kriteria dan bobot berhasil disimpan!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($_GET['status'] == 'added'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-plus-circle me-2"></i>Kriteria baru berhasil ditambahkan! Silakan atur bobotnya.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($_GET['status'] == 'deleted'): ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="fas fa-trash-alt me-2"></i>Kriteria berhasil dihapus! Pastikan total bobot tetap 1.00.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($_GET['status'] == 'invalid_bobot'): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>Gagal! Total bobot kriteria harus berjumlah 1.00.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="fas fa-edit me-2"></i>Atur Nama, Tipe, & Bobot</h5>
                <small class="text-muted">Gunakan titik (.) untuk angka desimal. Contoh: 0.25</small>
            </div>
            <div class="card-body">
                <form action="proses_kriteria.php" method="POST" id="formKriteria">
                    <input type="hidden" name="action" value="update_all">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="text-white" style="background-color: #6c5ce7;">
                                <tr>
                                    <th width="5%" class="text-center">No</th>
                                    <th width="35%">Nama Kriteria</th>
                                    <th width="20%">Tipe</th>
                                    <th width="20%">Bobot (0-1)</th>
                                    <th width="10%" class="text-center">Hasil</th>
                                    <th width="10%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($kriteria_list as $k): ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td>
                                        <input type="hidden" name="id[]" value="<?= $k['id']; ?>">
                                        <input type="text" name="nama_kriteria[]" class="form-control" value="<?= htmlspecialchars($k['nama_kriteria']); ?>" required>
                                    </td>
                                    <td>
                                        <select name="tipe[]" class="form-select">
                                            <option value="benefit" <?= $k['tipe'] == 'benefit' ? 'selected' : ''; ?>>Benefit</option>
                                            <option value="cost" <?= $k['tipe'] == 'cost' ? 'selected' : ''; ?>>Cost</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" min="0" max="1" class="form-control bobot-input" name="bobot[]" value="<?= $k['bobot']; ?>" required>
                                    </td>
                                    <td class="text-center">
                                        <span class="percentage-display fw-bold text-primary"><?= number_format($k['bobot'] * 100, 0); ?>%</span>
                                    </td>
                                    <td class="text-center">
                                        <a href="proses_kriteria.php?delete_id=<?= $k['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus kriteria ini? Semua nilai terkait akan ikut terhapus.')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot class="table-light fw-bold">
                                <tr>
                                    <th colspan="3" class="text-end">Total Bobot:</th>
                                    <th class="text-center"><span id="totalBobot">0.00</span></th>
                                    <th class="text-center"><span id="totalPercentage">0%</span></th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div id="warningBobot" class="alert alert-warning d-none">
                        <i class="fas fa-exclamation-triangle me-2"></i>Total bobot belum 1.00. Tombol simpan dinonaktifkan.
                    </div>
                    
                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary btn-lg shadow-sm" id="btnSimpan" style="background-color: #4834d4; border: none;">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form action="proses_kriteria.php" method="POST">
                <input type="hidden" name="action" value="add_new">
                <div class="modal-header text-white" style="background-color: #4834d4;">
                    <h5 class="modal-title fw-bold">Tambah Kriteria Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Kriteria</label>
                        <input type="text" name="nama_baru" class="form-control" placeholder="Contoh: Tes Skill" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tipe Kriteria</label>
                        <select name="tipe_baru" class="form-select">
                            <option value="benefit">Benefit (Semakin tinggi nilai semakin baik)</option>
                            <option value="cost">Cost (Semakin rendah nilai semakin baik)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary" style="background-color: #4834d4;">Tambahkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
function hitungTotal() {
    let total = 0;
    $('.bobot-input').each(function() {
        let n = parseFloat($(this).val()) || 0;
        total += n;
        $(this).closest('tr').find('.percentage-display').text(Math.round(n * 100) + '%');
    });
    $('#totalBobot').text(total.toFixed(2));
    $('#totalPercentage').text(Math.round(total * 100) + '%');
    
    // Validasi tombol simpan (toleransi desimal)
    if (Math.abs(total - 1.0) < 0.001) {
        $('#warningBobot').addClass('d-none');
        $('#btnSimpan').prop('disabled', false).removeClass('opacity-50');
    } else {
        $('#warningBobot').removeClass('d-none');
        $('#btnSimpan').prop('disabled', true).addClass('opacity-50');
    }
}

$(document).ready(function() {
    hitungTotal();
    $('.bobot-input').on('input', function() { hitungTotal(); });
});
</script>

<?php require_once 'footer.php'; ?>