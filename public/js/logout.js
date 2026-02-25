// 1. Fungsi Konfirmasi Logout (Tetap seperti yang kamu buat)
function confirmLogout() {
    Swal.fire({
        title: 'Ingin Keluar?',
        text: 'Sesi Anda akan berakhir di sini.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#1E2261',
        cancelButtonColor: '#e11d48',
        confirmButtonText: 'Ya, Keluar',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('logout-form').submit();
        }
    })
}

// 2. Logika Toast Otomatis (Berjalan saat halaman diload)
document.addEventListener('DOMContentLoaded', function() {
    // Definisi Toast Global
    const Toast = Swal.mixin({
        toast: true,
        position: 'top',
        showConfirmButton: false,
        timer: 3000,
        showClass: { popup: 'animate__animated animate__fadeInDown' },
        hideClass: { popup: 'animate__animated animate__fadeOutUp' }
    });

    // Ambil data dari elemen HTML yang dikirim Laravel (jika ada)
    // Kita cari apakah ada session success yang kita selipkan di body/meta
    const successMsg = document.querySelector('meta[name="success-message"]')?.content;
    
    if (successMsg) {
        Toast.fire({
            icon: 'success',
            title: successMsg
        });
    }
});