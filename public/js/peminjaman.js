function confirmAction(type, id, code) {
    let config = {
        title: '',
        html: '',
        icon: 'question',
        confirmButtonText: '',
        confirmButtonColor: '',
        formId: ''
    };

    switch (type) {
        case 'approve':
            config = {
                title: 'Setujui Peminjaman?',
                html: `Apakah Anda yakin ingin menyetujui peminjaman <b style="color: #1E2261;">${code}</b>?`,
                icon: 'question',
                confirmButtonText: 'Ya, Setujui',
                confirmButtonColor: '#22c55e',
                formId: `approve-form-${id}`
            };
            break;
        case 'reject':
            config = {
                title: 'Tolak Peminjaman?',
                html: `Apakah Anda yakin ingin menolak peminjaman <b style="color: #1E2261;">${code}</b>?`,
                icon: 'warning',
                confirmButtonText: 'Ya, Tolak',
                confirmButtonColor: '#ef4444',
                formId: `reject-form-${id}`
            };
            break;
        case 'return':
            config = {
                title: 'Konfirmasi Selesai?',
                html: `Konfirmasi bahwa buku <b style="color: #1E2261;">${code}</b> telah kembali dengan baik?`,
                icon: 'info',
                confirmButtonText: 'Ya, Selesaikan',
                confirmButtonColor: '#4338ca',
                formId: `return-form-${id}`
            };
            break;
    }

    Swal.fire({
        title: config.title,
        html: config.html,
        icon: config.icon,
        showCancelButton: true,
        confirmButtonColor: config.confirmButtonColor,
        cancelButtonColor: '#718096',
        confirmButtonText: config.confirmButtonText,
        cancelButtonText: 'Batal',
        reverseButtons: true,
        customClass: {
            popup: 'app-swal-popup-round'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.getElementById(config.formId);
            if (form) {
                form.submit();
            } else {
                Swal.fire('Error', 'Form tidak ditemukan!', 'error');
            }
        }
    });
}

function openFilterPeminjaman() {
    // Ambil URL dari input hidden di Blade
    const exportUrl = document.getElementById('urlExportPdfPeminjaman').value;

    Swal.fire({
        title: '<div class="app-swal-title">Laporan Peminjaman</div>',
        html: `
            <div style="text-align: left; padding: 0 10px;">
                <div style="margin-bottom: 15px;">
                    <label class="app-swal-label">Dari Tanggal</label>
                    <input type="date" id="start_date" class="app-swal-input">
                </div>
                <div style="margin-bottom: 15px;">
                    <label class="app-swal-label">Sampai Tanggal</label>
                    <input type="date" id="end_date" class="app-swal-input">
                </div>
                <div>
                    <label class="app-swal-label">Status Peminjaman</label>
                    <select id="filter_status_pinjam" class="app-swal-input">
                        <option value="">Semua Status</option>
                        <option value="Menunggu">Menunggu</option>
                        <option value="Dipinjam">Dipinjam</option>
                        <option value="Dikembalikan">Dikembalikan</option>
                        <option value="Terlambat">Terlambat</option>
                        <option value="Dalam Peninjauan">Dalam Peninjauan</option>
                        <option value="Ditolak">Ditolak</option>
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
                start_date: document.getElementById('start_date').value,
                end_date: document.getElementById('end_date').value,
                status: document.getElementById('filter_status_pinjam').value
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const params = new URLSearchParams(result.value).toString();
            // Gunakan exportUrl yang diambil dari elemen HTML
            window.open(`${exportUrl}?${params}`, '_blank');
        }
    });
}