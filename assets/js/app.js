// Data dari layout (diisi di footer.php)
var flash = document.getElementById('flash').dataset;

// Notifikasi sukses setelah tambah, ubah, atau hapus
if (flash.success) {
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: flash.success,
        timer: 2000,
        showConfirmButton: false
    });
}