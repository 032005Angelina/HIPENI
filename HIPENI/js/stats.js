// Inisialisasi Data Awal (Nanti ini diambil dari Database)
    let dataStats = {
        survey: 3,
        responden: 581,
        artikel: 5
    };

    // Fungsi untuk Update Tampilan Angka
    function refreshUI() {
        document.getElementById('count-survey').innerText = dataStats.survey;
        document.getElementById('count-responden').innerText = dataStats.responden;
        document.getElementById('count-artikel').innerText = dataStats.artikel;
    }

    // Fungsi Notifikasi Toast
    function showToast(pesan, tipe = 'survey') {
        const container = document.getElementById('notification-container');
        const toast = document.createElement('div');
        toast.className = 'toast';
        
        // Logika warna border berdasarkan tipe
        if(tipe === 'artikel') toast.style.borderLeftColor = '#f59e0b';
        
        toast.innerHTML = `
            <i class="ri-notification-3-line"></i>
            <div class="toast-text">${pesan}</div>
        `;
        
        container.appendChild(toast);

        // Hapus otomatis
        setTimeout(() => {
            toast.classList.add('fade-out');
            setTimeout(() => toast.remove(), 500);
        }, 4000);
    }

    // --- SIMULASI REAL-TIME ---
    
    // 1. Simulasi Responden Baru (Setiap 15 detik)
    setInterval(() => {
        dataStats.responden++;
        refreshUI();
        showToast("Seorang Perawat baru saja mengisi survey.");
    }, 15000);

    // 2. Simulasi Artikel Baru (Setiap 45 detik)
    setInterval(() => {
        dataStats.artikel++;
        refreshUI();
        showToast("Artikel riset baru telah dipublikasikan!", 'artikel');
    }, 45000);