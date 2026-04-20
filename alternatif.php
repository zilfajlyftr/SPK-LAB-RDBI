<?php
$page_title = 'Kelola Alternatif - SPK RDBI';
// PERBAIKAN: Semua file ada di folder yang sama, hapus ../
require_once 'db.php';
require_once 'header.php';

// Ambil semua alternatif
$stmt = $pdo->query("SELECT * FROM alternatif ORDER BY created_at DESC");
$alternatif_list = $stmt->fetchAll();

// Ambil semua kriteria untuk input nilai
$stmt = $pdo->query("SELECT * FROM kriteria ORDER BY id");
$kriteria_list = $stmt->fetchAll();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4"><i class="fas fa-users me-2"></i>Kelola Alternatif</h2>
        
        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'added'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>Alternatif berhasil ditambahkan!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($_GET['status'] == 'updated'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>Alternatif berhasil diperbarui!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($_GET['status'] == 'deleted'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>Alternatif berhasil dihapus!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($_GET['status'] == 'nilai_saved'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>Nilai berhasil disimpan!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($_GET['status'] == 'error'): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>Terjadi kesalahan! <?php echo htmlspecialchars($_GET['msg'] ?? ''); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Tambah Alternatif Baru</h5>
            </div>
            <div class="card-body">
                <form action="proses_alternatif.php" method="POST" class="row g-3">
                    <input type="hidden" name="action" value="add">
                    <div class="col-md-5">
                        <label for="nama_alternatif" class="form-label">Nama Alternatif <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_alternatif" name="nama_alternatif" required>
                    </div>
                    <div class="col-md-4">
                        <label for="nim" class="form-label">NIM <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nim" name="nim" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-plus me-2"></i>Tambah
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-table me-2"></i>Daftar Alternatif</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tableAlternatif" class="table table-hover table-striped">
                        <thead class="table-primary" style="background-color: #6c5ce7;">
                            <tr>
                                <th>No</th>
                                <th>Nama Alternatif</th>
                                <th>NIM</th>
                                <th>Tanggal Ditambahkan</th>
                                <th width="20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            foreach ($alternatif_list as $alt): 
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($alt['nama_alternatif']); ?></td>
                                <td><?php echo htmlspecialchars($alt['nim']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($alt['created_at'])); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-warning btn-edit" 
                                            data-id="<?php echo $alt['id']; ?>"
                                            data-nama="<?php echo htmlspecialchars($alt['nama_alternatif']); ?>"
                                            data-nim="<?php echo htmlspecialchars($alt['nim']); ?>">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button class="btn btn-sm btn-info btn-nilai" 
                                            data-id="<?php echo $alt['id']; ?>"
                                            data-nama="<?php echo htmlspecialchars($alt['nama_alternatif']); ?>">
                                        <i class="fas fa-star"></i> Input Nilai
                                    </button>
                                    <button class="btn btn-sm btn-danger btn-hapus" 
                                            data-id="<?php echo $alt['id']; ?>"
                                            data-nama="<?php echo htmlspecialchars($alt['nama_alternatif']); ?>">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="proses_alternatif.php" method="POST">
                <div class="modal-header bg-warning text-white">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Alternatif</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label for="edit_nama" class="form-label">Nama Alternatif <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_nama" name="nama_alternatif" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_nim" class="form-label">NIM <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_nim" name="nim" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning"><i class="fas fa-save me-2"></i>Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalNilai" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="proses_nilai.php" method="POST" id="formNilai">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title"><i class="fas fa-star me-2"></i>Input Nilai - <span id="nilai_nama_alternatif"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="alternatif_id" id="nilai_alternatif_id">
                    <p class="text-muted">Masukkan nilai untuk setiap kriteria (skala 1-100).</p>
                    
                    <div id="nilaiInputContainer">
                        <?php foreach ($kriteria_list as $k): ?>
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                <?php echo htmlspecialchars($k['nama_kriteria']); ?>
                                <span class="badge bg-<?php echo $k['tipe'] == 'benefit' ? 'success' : 'warning'; ?> ms-2">
                                    <?php echo ucfirst($k['tipe']); ?>
                                </span>
                            </label>
                            <input type="number" 
                            name="nilai[<?= $k['id']; ?>]" 
                            class="form-control nilai-input" 
                            data-kriteria-id="<?= $k['id']; ?>"
                            step="any" 
                            min="0" 
                            placeholder="Masukkan nilai (contoh: 3.75)" 
                            required>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info"><i class="fas fa-save me-2"></i>Simpan Nilai</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
$(document).ready(function() {
    // DataTable
    if ($.fn.DataTable) {
        $('#tableAlternatif').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
            }
        });
    }
    
    // Edit alternatif
    $('.btn-edit').on('click', function() {
        $('#edit_id').val($(this).data('id'));
        $('#edit_nama').val($(this).data('nama'));
        $('#edit_nim').val($(this).data('nim'));
        $('#modalEdit').modal('show');
    });
    
    // Input nilai
    $('.btn-nilai').on('click', function() {
        const id = $(this).data('id');
        const nama = $(this).data('nama');
        
        $('#nilai_alternatif_id').val(id);
        $('#nilai_nama_alternatif').text(nama);
        
        // PERBAIKAN: URL AJAX langsung ke proses_nilai.php
        $.ajax({
            url: 'proses_nilai.php',
            method: 'GET',
            data: { action: 'get', alternatif_id: id },
            dataType: 'json',
            success: function(data) {
                $('.nilai-input').val('');
                if (data.length > 0) {
                    data.forEach(function(item) {
                        $('.nilai-input[data-kriteria-id="' + item.kriteria_id + '"]').val(item.nilai);
                    });
                }
            }
        });
        
        $('#modalNilai').modal('show');
    });
    
    // Hapus alternatif
    $('.btn-hapus').on('click', function() {
        const id = $(this).data('id');
        const nama = $(this).data('nama');
        
        if (confirm('Apakah Anda yakin ingin menghapus alternatif "' + nama + '"?')) {
            // PERBAIKAN: Action langsung ke proses_alternatif.php
            const form = $('<form>', {
                'method': 'POST',
                'action': 'proses_alternatif.php'
            });
            
            form.append($('<input>', { 'type': 'hidden', 'name': 'action', 'value': 'delete' }));
            form.append($('<input>', { 'type': 'hidden', 'name': 'id', 'value': id }));
            
            $('body').append(form);
            form.submit();
        }
    });
});
</script>

<?php require_once 'footer.php'; ?>