// =========================================================================
// 1. FUNGSI GLOBAL
// =========================================================================

// Fungsi Pencarian & Filter Kategori (Client Side)
function filterBooks() {
    const searchVal = document.getElementById('searchInput').value.toLowerCase();
    const catVal = document.getElementById('categoryFilter').value;
    const cards = document.querySelectorAll('.book-anchor');
    let found = 0;

    cards.forEach(card => {
        const info = card.querySelector('.book-card-horizontal');
        const title = info.dataset.title;
        const author = info.dataset.author;
        const category = info.dataset.category;

        const matchSearch = title.includes(searchVal) || author.includes(searchVal);
        const matchCat = (catVal === 'all' || category === catVal);

        if (matchSearch && matchCat) {
            card.style.display = "block";
            found++;
        } else {
            card.style.display = "none";
        }
    });

    const noMatch = document.getElementById('no-match');
    if (found === 0 && cards.length > 0) {
        if (!noMatch) {
            const msg = `<div id="no-match" style="grid-column: 1/-1; text-align: center; padding: 20px; color: #888;">Buku tidak ditemukan.</div>`;
            document.getElementById('bookGrid').insertAdjacentHTML('beforeend', msg);
        }
    } else {
        if (noMatch) noMatch.remove();
    }
}

// Fungsi Urutkan (Server Side - Refresh Halaman)
function applyFilters() {
    const sort = document.getElementById('sortFilter').value;
    window.location.href = window.location.pathname + "?sort=" + sort;
}

// Fungsi Hapus Favorit
function hapusFavorit(id) {
    if (typeof id === 'object') return;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    Swal.fire({
        title: 'Hapus Favorit?',
        text: "Buku akan dihapus dari koleksimu.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/favorit/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({
                        toast: true,
                        position: 'top',
                        icon: 'success',
                        title: 'Berhasil dihapus dari favorit',
                        showConfirmButton: false,
                        timer: 3000,
                        showClass: { popup: 'animate__animated animate__fadeInDown' },
                        hideClass: { popup: 'animate__animated animate__fadeOutUp' }
                    });

                    const element = document.querySelector(`.book-anchor[data-id="${id}"]`);
                    if (element) {
                        element.style.transition = '0.4s ease';
                        element.style.opacity = '0';
                        element.style.transform = 'scale(0.9)';
                        setTimeout(() => {
                            element.remove();
                            const grid = document.getElementById('bookGrid');
                            if (grid && grid.querySelectorAll('.book-anchor').length === 0) {
                                location.reload();
                            }
                        }, 400);
                    }
                }
            });
        }
    });
}

// Fungsi Modal Pinjam
function toggleModal(show, isBorrowed = false) {
    if (show && isBorrowed) {
        Swal.fire({
            icon: 'warning',
            title: 'Oops!',
            text: 'Buku ini sedang kamu pinjam. Harap kembalikan buku sebelum meminjam lagi.',
            confirmButtonColor: '#1e2261'
        });
        return;
    }

    const modal = document.getElementById('modalPinjam');
    if (modal) {
        if (show) {
            modal.classList.add('active');
            document.getElementById('tgl_pinjam').value = new Date().toISOString().split('T')[0];
            let dueSoon = new Date();
            dueSoon.setDate(dueSoon.getDate() + 7);
            document.getElementById('tgl_kembali').value = dueSoon.toISOString().split('T')[0];
            document.getElementById('agree_terms').checked = false;
        } else {
            modal.classList.remove('active');
        }
    }
}

// Fungsi Hapus Ulasan
function confirmDelete(id) {
    Swal.fire({
        title: 'Hapus Ulasan?',
        text: "Ulasan ini akan dihapus secara permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    });
}

// =========================================================================
// 2. LOGIKA UTAMA
// =========================================================================

document.addEventListener('DOMContentLoaded', () => {
    const $ = (id) => document.getElementById(id);
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    // --- A. Logika Favorit (Cek Status & Tambah) ---
    const btnFav = $('btnTambahFavorit');
    
    if (btnFav) {
        const bookTitle = btnFav.dataset.title;
        const icon = btnFav.querySelector('i');

        // 1. Cek Status saat halaman load (Agar icon otomatis merah jika sudah favorit)
        fetch(`/favorit/check/${encodeURIComponent(bookTitle)}`)
            .then(res => res.json())
            .then(data => {
                if (data.isFavorited) {
                    icon.classList.remove('fa-regular');
                    icon.classList.add('fa-solid');
                    icon.style.color = "#ef4444";
                }
            })
            .catch(err => console.error("Gagal cek status favorit:", err));

        // 2. Klik untuk Tambah Favorit (Logika awal kamu)
        btnFav.addEventListener('click', function(e) {
            e.preventDefault();
            const data = this.dataset;

            fetch(data.urlStore, {
                method: "POST",
                headers: { 
                    "Content-Type": "application/json", 
                    "X-CSRF-TOKEN": csrfToken,
                    "Accept": "application/json"
                },
                body: JSON.stringify({ 
                    judul: data.title, 
                    penulis: data.author, 
                    cover: data.img, 
                    kategori: data.cat 
                })
            })
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success') {
                    // Perubahan Ikon secara instan
                    icon.classList.remove('fa-regular');
                    icon.classList.add('fa-solid');
                    icon.style.color = "#ef4444";
                    
                    // Modal Konfirmasi Sesuai Kode Awal Kamu
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Buku telah ditambahkan ke daftar favorit.',
                        icon: 'success',
                        showCancelButton: true,
                        confirmButtonText: 'Lihat Favorit',
                        cancelButtonText: 'Oke'
                    }).then((result) => {
                        if (result.isConfirmed) window.location.href = data.urlView;
                    });
                } else {
                    Swal.fire('Info', res.message, 'info');
                }
            })
            .catch(err => {
                console.error("Error Favorit:", err);
                Swal.fire('Error', 'Terjadi kesalahan sistem.', 'error');
            });
        });
    }

    // --- B. Logika Pinjam Buku ---
    const formPinjam = $('formPinjamBuku');
    if (formPinjam) {
        formPinjam.addEventListener('submit', function(e) {
            e.preventDefault(); 
            const agreeTerms = $('agree_terms').checked;
            const urlStore = this.dataset.urlStore;
            const urlDetailTemplate = this.dataset.urlDetail;

            if (!agreeTerms) {
                return Swal.fire('Peringatan', 'Anda harus menyetujui ketentuan peminjaman!', 'warning');
            }

            Swal.showLoading();

            fetch(urlStore, {
                method: "POST",
                headers: { 
                    "Content-Type": "application/json", 
                    "X-CSRF-TOKEN": csrfToken,
                    "Accept": "application/json"
                },
                body: JSON.stringify({ 
                    book_id: $('book_id').value,
                    tanggal_pinjam: $('tgl_pinjam').value,
                    nama: $('pinjam_name').value,
                    email: $('pinjam_email').value
                })
            })
            .then(async res => {
                const result = await res.json();
                if (!res.ok) throw new Error(result.message || 'Gagal menyimpan');
                return result;
            })
            .then(res => {
    Swal.close();
    if(res.status === 'success') {
        Swal.fire({
            title: 'Berhasil!',
            text: res.message,
            icon: 'success',
            confirmButtonText: 'LIHAT KODE PEMINJAMAN',
            confirmButtonColor: '#1e2261'
        }).then((result) => {
            // Jika tombol diklik
            if (result.isConfirmed) {
                window.location.href = urlDetailTemplate.replace(':id', res.id);
            }
        });
    } else {
        Swal.fire('Info', res.message, 'info');
    }
})
            .catch(err => {
                Swal.close();
                Swal.fire('Error', err.message, 'error');
            });
        });
    }
});