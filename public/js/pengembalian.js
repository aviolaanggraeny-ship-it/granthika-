document.addEventListener('DOMContentLoaded', () => {
        const btnKembalikan = document.getElementById('btnKembalikan');
        if (btnKembalikan) {
            btnKembalikan.addEventListener('click', function() {
                Swal.fire({
                    title: 'Kembalikan Buku?',
                    html: `
                        <div style="text-align: left; background: #f8fafc; padding: 15px; border-radius: 12px; border: 1px solid #e2e8f0; margin-top: 10px;">
                            <div style="display: flex; gap: 12px; align-items: center; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #e2e8f0;">
                                <img src="{{ asset('asset/' . $item->cover) }}" style="width: 45px; height: 65px; border-radius: 4px; object-fit: cover;">
                                <div>
                                    <h4 style="margin: 0; font-size: 14px; color: #1e293b;">{{ $item->judul }}</h4>
                                    <p style="margin: 0; font-size: 12px; color: #64748b;">{{ $item->penulis }}</p>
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

                        fetch("{{ route('peminjaman.kembalikan', $item->id) }}", {
                            method: "POST",
                            headers: { 
                                "Content-Type": "application/json", 
                                "X-CSRF-TOKEN": "{{ csrf_token() }}" 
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
                                    window.location.href = "{{ route('riwayat') }}";
                                });
                            } else {
                                Swal.fire('Gagal', res.message, 'error');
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