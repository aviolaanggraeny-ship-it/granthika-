/**
 * Fungsi Modal Filter Unduh PDF
 */
function openFilterKoleksi() {
    const btn = document.getElementById('btnExportPdf');
    const exportUrl = btn.getAttribute('data-url');
    const allCats = JSON.parse(btn.getAttribute('data-cats'));

    // Susun opsi kategori
    let categoryOptions = '<option value="">Semua Kategori</option>';
    allCats.forEach(cat => {
        categoryOptions += `<option value="${cat}">${cat}</option>`;
    });

    Swal.fire({
        title: '<div class="app-swal-title">Unduh Data Koleksi Buku</div>',
        html: `
            <div style="text-align: left; padding: 0 10px;">
                <div style="margin-bottom: 20px;">
                    <label class="app-swal-label">Jenis Kategori</label>
                    <select id="filter_kategori" class="app-swal-input">
                        ${categoryOptions}
                    </select>
                </div>
                <div>
                    <label class="app-swal-label">Status Buku</label>
                    <select id="filter_status" class="app-swal-input">
                        <option value="">Semua Status</option>
                        <option value="Tersedia">Tersedia</option>
                        <option value="Tidak Tersedia">Tidak Tersedia</option>
                    </select>
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Unduh PDF',
        cancelButtonText: 'Batal',
        buttonsStyling: false,
        reverseButtons: true,
        customClass: {
            popup: 'app-swal-popup',
            confirmButton: 'btn-swal-confirm',
            cancelButton: 'btn-swal-cancel'
        },
        preConfirm: () => {
            return {
                kategori: document.getElementById('filter_kategori').value,
                status: document.getElementById('filter_status').value
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const params = new URLSearchParams({
                kategori: result.value.kategori,
                status: result.value.status
            }).toString();
            window.open(`${exportUrl}?${params}`, '_blank');
        }
    });
}

/**
 * Fungsi Modal Delete Custom
 */
function openDeleteModal(bookId, bookTitle) {
    const titleSpan = document.getElementById('deleteItemTitle');
    if (titleSpan) titleSpan.textContent = bookTitle;
    
    let deleteUrl = document.getElementById('urlDeletePattern').value;
    deleteUrl = deleteUrl.replace(':id', bookId);
    
    document.getElementById('deleteForm').action = deleteUrl;
    document.getElementById('deleteModal').style.display = 'flex'; 
}

function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
}

/**
 * Tutup modal saat klik luar kotak
 */
window.onclick = function(event) {
    const modal = document.getElementById('deleteModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}