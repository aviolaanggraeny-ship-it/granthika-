function openFilterPengguna() {
    const exportUrl = document.getElementById('urlExportPdf').value;

    const urlParams = new URLSearchParams(window.location.search);
    const currentSearch = urlParams.get('search') || '';
    const currentStatus = urlParams.get('status') || '';
    const pageTitle = document.querySelector('h1').innerText;
    const role = pageTitle.includes('Petugas') ? 'Petugas' : 'Anggota';

    const params = new URLSearchParams({
        role: role,
        status: currentStatus,
        search: currentSearch 
    }).toString();
    
    window.open(`${exportUrl}?${params}`, '_blank');
}

function openDeleteUserModal(userId, userName) {
    const titleSpan = document.getElementById('deleteUserNameDisplay');
    if(titleSpan) titleSpan.textContent = userName;

    let deleteUrl = document.getElementById('urlDeletePattern').value; 
    deleteUrl = deleteUrl.replace(':id', userId);
    
    const form = document.getElementById('deleteUserForm');
    if(form) {
        form.action = deleteUrl;
        document.getElementById('deleteUserModal').style.display = 'flex'; 
    }
}

function closeDeleteUserModal() {
    document.getElementById('deleteUserModal').style.display = 'none';
}

window.addEventListener('click', function(event) {
    const deleteModal = document.getElementById('deleteUserModal');
    if (event.target == deleteModal) {
        deleteModal.style.display = 'none';
    }
});