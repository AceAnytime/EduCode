import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// =============================================
// Data Panduan Sesuai Aplikasi EduCode
// =============================================
const steps = [
    {
        label: "Dashboard",
        title: "Halaman Dashboard",
        desc: "Ini adalah beranda utama EduCode. Kamu bisa melihat persentase materi yang sudah diselesaikan, total materi, dan sisa materi. Dari sini kamu juga bisa langsung memilih menu Materi, Latihan, Tugas, atau Praktik."
    },
    {
        label: "Materi",
        title: "Halaman Materi",
        desc: "Di halaman ini, kamu bisa memilih materi yang hendak diakses. Setiap materi tersedia dalam 2 format: teks bacaan dan video pembelajaran. Pilih yang paling sesuai dengan gaya belajarmu."
    },
    {
        label: "Latihan",
        title: "Halaman Latihan",
        desc: "Halaman ini khusus untuk berlatih soal pilihan ganda sebelum mengerjakan tes sebenarnya. Kamu bisa mengulang latihan kapan saja untuk mengasah pemahamanmu. Tidak ada batas waktu di sini, jadi santai saja."
    },
    {
        label: "Tugas",
        title: "Halaman Tugas",
        desc: "Di sini kamu akan mengerjakan soal pilihan ganda sebagai tugas penilaian. Perhatikan waktu. Kamu hanya memiliki waktu 1 jam (60 menit) untuk menyelesaikan semua soal. Pastikan kamu fokus."
    },
    {
        label: "Praktik",
        title: "Halaman Praktik (Compiler AI)",
        desc: "Ini adalah halaman compiler interaktif. Kamu bisa menulis program, lalu jalankan (compile) untuk mendapatkan feedback dari AI. Feedback akan memberikan skor, kelebihan, kekurangan, dan saran perbaikan untuk kode yang kamu tulis. Sangat berguna untuk belajar dari kesalahan."
    }
];

// =============================================
// Logika Utama
// =============================================
document.addEventListener('DOMContentLoaded', function () {
    let currentStep = 0;
    const overlay = document.getElementById('tourOverlay');
    const dotElements = document.querySelectorAll('.step-dot');
    const titleEl = document.getElementById('tourTitle');
    const descEl = document.getElementById('tourDesc');
    const iconEl = document.getElementById('tourIcon');
    const nextBtn = document.getElementById('nextBtn');
    const prevBtn = document.getElementById('prevBtn');
    const skipBtn = document.getElementById('skipBtn');
    const helpBtn = document.getElementById('helpButton');

    // Jika elemen tidak ditemukan, hentikan eksekusi (misal di halaman login)
    if (!overlay || !dotElements.length || !titleEl || !descEl || !iconEl || !nextBtn || !prevBtn || !skipBtn || !helpBtn) {
        console.warn('Elemen panduan tidak ditemukan. Pastikan kode HTML sudah dimasukkan di layout.');
        return;
    }

    function updateStep(index) {
        const step = steps[index];
        if (!step) return;

        iconEl.textContent = step.label;
        titleEl.textContent = step.title;
        descEl.textContent = step.desc;

        dotElements.forEach((dot, i) => {
            dot.classList.toggle('active', i === index);
        });

        prevBtn.style.display = index === 0 ? 'none' : 'inline-block';

        if (index === steps.length - 1) {
            nextBtn.textContent = 'Selesai';
        } else {
            nextBtn.textContent = 'Lanjut';
        }
        currentStep = index;
    }

    function openTour() {
        overlay.classList.add('active');
        updateStep(0);
        document.body.style.overflow = 'hidden';
    }

    function closeTour() {
        overlay.classList.remove('active');
        document.body.style.overflow = 'auto';
        localStorage.setItem('app_tour_completed', 'true');
    }

    nextBtn.addEventListener('click', function() {
        if (currentStep === steps.length - 1) {
            closeTour();
        } else {
            updateStep(currentStep + 1);
        }
    });

    prevBtn.addEventListener('click', function() {
        if (currentStep > 0) {
            updateStep(currentStep - 1);
        }
    });

    skipBtn.addEventListener('click', closeTour);

    helpBtn.addEventListener('click', function() {
        openTour();
    });

    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) {
            closeTour();
        }
    });

    // Deteksi akses pertama kali
    const hasVisited = localStorage.getItem('app_tour_completed');
    if (!hasVisited) {
        setTimeout(openTour, 1200);
    }

    console.log('Panduan EduCode siap. Klik tombol Bantuan untuk membuka ulang.');
});
