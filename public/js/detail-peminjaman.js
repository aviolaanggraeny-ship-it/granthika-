document.addEventListener('DOMContentLoaded', () => {
        const btnKembalikan = document.getElementById('btnKembalikan');
        if (btnKembalikan) {
            btnKembalikan.addEventListener('click', function() {
                // Ambil data dari elemen HTML
                const bookTitle = document.querySelector('.book-title-main')?.textContent || 'Buku';
                const bookAuthor = document.querySelector('.book-author-main')?.textContent || 'Penulis';
                const bookCover = document.querySelector('.image-box img')?.src || '';
                const kembaliRoute = btnKembalikan.dataset.route || window.location.pathname + '/kembalikan';
                const riwayatRoute = btnKembalikan.dataset.riwayat || '/riwayat';
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                
                Swal.fire({
                    title: 'Kembalikan Buku?',
                    html: `
                        <div style="text-align: left; background: #f8fafc; padding: 15px; border-radius: 12px; border: 1px solid #e2e8f0; margin-top: 10px;">
                            <div style="display: flex; gap: 12px; align-items: center; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #e2e8f0;">
                                <img src="${bookCover}" style="width: 45px; height: 65px; border-radius: 4px; object-fit: cover;">
                                <div>
                                    <h4 style="margin: 0; font-size: 14px; color: #1e293b;">${bookTitle}</h4>
                                    <p style="margin: 0; font-size: 12px; color: #64748b;">${bookAuthor}</p>
                                </div>
                            </div>
                            <p style="font-size: 12px; color: #64748b; margin: 0;">Petugas akan memverifikasi kondisi buku setelah Anda mengonfirmasi pengembalian ini.</p>
                        </div>
                    `,
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Kembalikan',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#1E2261',
                    cancelButtonColor: '#94a3b8',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Memproses...',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            didOpen: () => { Swal.showLoading(); }
                        });

                        fetch(kembaliRoute, {
                            method: "POST",
                            headers: { 
                                "Content-Type": "application/json", 
                                "X-CSRF-TOKEN": csrfToken
                            }
                        })
                        .then(res => res.json())
                        .then(res => {
                            if (res.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: 'Permintaan pengembalian telah dikirim.',
                                    confirmButtonColor: '#1E2261'
                                }).then(() => {
                                    window.location.href = riwayatRoute;
                                });
                            } else {
                                Swal.fire('Gagal', res.message || 'Terjadi kesalahan.', 'error');
                            }
                        })
                        .catch(err => {
                            Swal.fire('Error', 'Terjadi kesalahan sistem.', 'error');
                        });
                    }
                });
            });
        }
    });