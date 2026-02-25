document.addEventListener('DOMContentLoaded', () => {
    const categoryFilter = document.getElementById('categoryFilter');
    const sortFilter = document.getElementById('sortFilter');
    const searchInput = document.getElementById('searchInput');
    const btnApply = document.getElementById('btnApply');
    const bookGrid = document.getElementById('bookGrid');

    function filterAndSortBooks() {
        // Ambil elemen anchor setiap kali fungsi dijalankan
        const anchors = Array.from(document.querySelectorAll('.book-anchor'));
        const category = categoryFilter.value;
        const search = searchInput.value.toLowerCase();
        const sortBy = sortFilter.value;

        // 1. Filtering
        anchors.forEach(anchor => {
            const card = anchor.querySelector('.book-card-horizontal');
            const matchCategory = category === 'all' || card.dataset.category === category;
            const matchSearch = card.dataset.title.includes(search) || card.dataset.author.includes(search);

            anchor.style.display = (matchCategory && matchSearch) ? 'block' : 'none';
        });

        // 2. Sorting
        anchors.sort((a, b) => {
            const cardA = a.querySelector('.book-card-horizontal');
            const cardB = b.querySelector('.book-card-horizontal');

            if (sortBy === 'populer') {
                return parseInt(cardB.dataset.views) - parseInt(cardA.dataset.views);
            } else if (sortBy === 'terbaru') {
                return new Date(cardB.dataset.date) - new Date(cardA.dataset.date);
            }
            return 0;
        });

        // 3. DOM Update
        anchors.forEach(anchor => {
            bookGrid.appendChild(anchor); 
        });
    }

    // Event Listener
    if (btnApply) {
        btnApply.addEventListener('click', (e) => {
            e.preventDefault();
            filterAndSortBooks();
        });
    }

    // Live search tetap jalan
    searchInput.addEventListener('input', filterAndSortBooks);
    
    // Jalankan awal
    filterAndSortBooks();
});

// Fungsi Pinjam 
function prosesPinjam(event, urlDetail) {
    event.preventDefault();
    event.stopPropagation();

    Swal.fire({
        title: 'Menuju Halaman Pinjam',
        text: 'Sedang menyiapkan data buku...',
        timer: 800,
        timerProgressBar: true,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
            Swal.getPopup().style.fontFamily = 'Poppins, sans-serif';
        },
        willClose: () => {
            window.location.href = urlDetail;
        }
    });
}