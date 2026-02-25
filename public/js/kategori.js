function openDeleteKategoriModal(deleteUrl, kategoriTitle) {
    document.getElementById('deleteKategoriTitle').textContent = kategoriTitle;
    document.getElementById('deleteKategoriForm').action = deleteUrl;
    document.getElementById('deleteKategoriModal').style.display = 'flex';
}

function closeDeleteKategoriModal() {
    document.getElementById('deleteKategoriModal').style.display = 'none';
}