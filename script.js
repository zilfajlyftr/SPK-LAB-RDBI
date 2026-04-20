/**
 * Custom JavaScript for SPK RDBI
 */

// Auto-dismiss alerts after 5 seconds
$(document).ready(function() {
    // Memastikan alert hilang otomatis untuk kenyamanan user
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);

    // Console log untuk debugging (hanya di development/localhost)
    if (window.location.hostname === 'localhost') {
        console.log('SPK RDBI System Loaded');
    }
});

// Confirm delete actions
// Menggunakan delegasi event agar tombol yang dimuat dinamis tetap berfungsi
$(document).on('click', '.btn-delete, .btn-hapus', function(e) {
    const nama = $(this).data('nama') || 'data ini';
    if (!confirm('Apakah Anda yakin ingin menghapus ' + nama + '?')) {
        e.preventDefault();
        return false;
    }
});

// Ganti bagian Number input validation di script.js
$(document).on('input', 'input[type="number"][min][max]', function() {
    let val = parseFloat($(this).val());
    let min = parseFloat($(this).attr('min'));
    let max = parseFloat($(this).attr('max'));
    
    // Jika input bukan angka (kosong), jangan paksa valuenya
    if (isNaN(val)) return; 

    if (val < min) $(this).val(min);
    if (val > max) $(this).val(max);
});

// DataTable default configuration (Bahasa Indonesia)
if ($.fn.DataTable) {
    $.extend(true, $.fn.dataTable.defaults, {
        language: {
            "sEmptyTable": "Tidak ada data yang tersedia",
            "sInfo": "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
            "sInfoEmpty": "Menampilkan 0 sampai 0 dari 0 entri",
            "sInfoFiltered": "(disaring dari _MAX_ total entri)",
            "sLengthMenu": "Tampilkan _MENU_ entri",
            "sLoadingRecords": "Memuat...",
            "sProcessing": "Sedang memproses...",
            "sSearch": "Cari:",
            "sZeroRecords": "Tidak ditemukan data yang sesuai",
            "oPaginate": {
                "sFirst": "Pertama",
                "sLast": "Terakhir",
                "sNext": "Selanjutnya",
                "sPrevious": "Sebelumnya"
            }
        },
        pageLength: 10,
        responsive: true
    });
}

// Tooltip initialization (Fitur Bootstrap 5)
if (typeof bootstrap !== 'undefined') {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// Form validation helper untuk feedback visual Bootstrap
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (form && !form.checkValidity()) {
        form.classList.add('was-validated');
        return false;
    }
    return true;
}

// Number formatting helper
function formatNumber(num, decimals = 2) {
    return parseFloat(num).toFixed(decimals);
}

// Print helper (digunakan untuk cetak laporan sederhana)
function printElement(elementId) {
    const printContent = document.getElementById(elementId);
    if (!printContent) return;
    
    const originalContent = document.body.innerHTML;
    document.body.innerHTML = printContent.innerHTML;
    window.print();
    document.body.innerHTML = originalContent;
    location.reload(); // Reload untuk mengembalikan event listener JS
}

// Smooth scroll to top
$(document).on('click', '.scroll-to-top', function() {
    $('html, body').animate({ scrollTop: 0 }, 'slow');
    return false;
});