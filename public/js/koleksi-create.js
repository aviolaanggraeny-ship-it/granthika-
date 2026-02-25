const fileInput = document.getElementById('file-input-field');
    const imagePreview = document.getElementById('image-preview');
    const placeholder = document.getElementById('placeholder-content');
    const previewCard = document.getElementById('drop-zone');

    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // Set sumber gambar ke hasil pembacaan file
                imagePreview.src = e.target.result;
                // Tampilkan elemen gambar & sembunyikan placeholder
                imagePreview.style.display = 'block';
                placeholder.style.display = 'none';
                // Ubah tampilan border (opsional)
                previewCard.style.borderStyle = 'solid';
            }
            reader.readAsDataURL(file);
        }
    });