function showUlasanModal(btn) {
    // 1. Ambil data dari atribut data tombol yang diklik
    const rating = btn.getAttribute('data-rating');
    const ulasanText = btn.getAttribute('data-ulasan');
    const ulasanDate = btn.getAttribute('data-tanggal');
    
    // 2. Build rating bintang secara dinamis
    let ratingHtml = '';
    for (let i = 1; i <= 5; i++) {
        if (i <= rating) {
            ratingHtml += '<i class="fa-solid fa-star" style="color: #f59e0b; margin-right: 2px;"></i>';
        } else {
            ratingHtml += '<i class="fa-regular fa-star" style="color: #cbd5e1; margin-right: 2px;"></i>';
        }
    }
    
    // 3. Tampilkan SweetAlert2
    Swal.fire({
        title: '<span style="font-size: 18px; color: #1E2261; font-weight: 700;">Detail Ulasan Pengguna</span>',
        html: `
            <div style="text-align: left; padding: 5px;">
                <div style="margin-bottom: 12px; display: flex; align-items: center; gap: 10px;">
                    <span style="font-size: 13px; font-weight: 600; color: #64748b;">Rating:</span>
                    <span style="font-size: 14px;">
                        ${ratingHtml} <strong style="color: #334155; margin-left: 5px;">(${rating}/5)</strong>
                    </span>
                </div>
                <div style="background: #f8fafc; padding: 15px; border-radius: 12px; border: 1px solid #e2e8f0; position: relative;">
                    <i class="fa-solid fa-quote-left" style="position: absolute; top: 10px; left: 10px; opacity: 0.1; font-size: 20px;"></i>
                    <p style="font-size: 14px; color: #334155; line-height: 1.6; margin: 0; font-style: italic; position: relative; z-index: 1;">
                        "${ulasanText}"
                    </p>
                </div>
                <div style="margin-top: 12px; font-size: 11px; color: #94a3b8; text-align: right; font-weight: 500;">
                    <i class="fa-regular fa-calendar"></i> Diulas pada: ${ulasanDate}
                </div>
            </div>
        `,
        width: '420px',
        confirmButtonText: 'Tutup',
        confirmButtonColor: '#1E2261',
        showCloseButton: true,
        customClass: {
            popup: 'app-swal-popup-round'
        },
        showClass: {
            popup: 'animate__animated animate__fadeInUp animate__faster'
        }
    });
}