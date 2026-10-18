<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MateriCppSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data lama
        DB::table('materi')
            ->where('is_default', true)
            ->delete();

        $materi = [];

        // Hanya 1 set materi dengan gaya_belajar = 'default'
        $materi[] = [
            'urutan' => 1,
            'judul' => 'Apa itu C++? - Pengenalan Pemrograman',
            'gaya_belajar' => 'default',
            'file' => '',
            'konten' => $this->modul1(),
            'is_default' => true,
            'video_url' => 'https://www.youtube.com/embed/WtBF_-pLrjE',
        ];
        $materi[] = [
            'urutan' => 2,
            'judul' => 'Struktur Program C++ - Memulai Koding',
            'gaya_belajar' => 'default',
            'file' => '',
            'konten' => $this->modul2(),
            'is_default' => true,
            'video_url' => 'https://www.youtube.com/embed/kxarfCiubWc',
        ];
        $materi[] = [
            'urutan' => 3,
            'judul' => 'Variabel & Tipe Data - Menyimpan Data',
            'gaya_belajar' => 'default',
            'file' => '',
            'konten' => $this->modul3(),
            'is_default' => true,
            'video_url' => 'https://www.youtube.com/embed/goXmjziRwUo',
        ];
        $materi[] = [
            'urutan' => 4,
            'judul' => 'Input & Output - Berinteraksi dengan Program',
            'gaya_belajar' => 'default',
            'file' => '',
            'konten' => $this->modul4(),
            'is_default' => true,
            'video_url' => 'https://www.youtube.com/embed/Wzxknjyd3hE',
        ];
        $materi[] = [
            'urutan' => 5,
            'judul' => 'Kondisi (if/else) - Membuat Keputusan',
            'gaya_belajar' => 'default',
            'file' => '',
            'konten' => $this->modul5(),
            'is_default' => true,
            'video_url' => 'https://www.youtube.com/embed/VSL19lCLqHk',
        ];
        $materi[] = [
            'urutan' => 6,
            'judul' => 'Perulangan (Loop) - Mengulang Perintah',
            'gaya_belajar' => 'default',
            'file' => '',
            'konten' => $this->modul6(),
            'is_default' => true,
            'video_url' => 'https://www.youtube.com/embed/cYg8Tjle_Q4',
        ];

        foreach ($materi as $m) {
            DB::table('materi')->updateOrInsert(
                ['urutan' => $m['urutan'], 'gaya_belajar' => $m['gaya_belajar']],
                array_merge($m, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }

    private function getCss(): string
    {
        return <<<CSS
<style>
.materi-container {
    max-width: 920px;
    margin: 0 auto;
    padding: 20px;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    line-height: 1.8;
    color: #1a1a2e;
    background: #f8f9fc;
    border-radius: 12px;
}

.materi-header {
    background: linear-gradient(135deg, #4361ee 0%, #7c3aed 100%);
    color: #ffffff;
    padding: 28px 32px;
    border-radius: 12px 12px 0 0;
    margin: -20px -20px 0 -20px;
}
.materi-badge {
    display: inline-block;
    background: #e94560;
    color: #ffffff;
    padding: 2px 16px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}
.materi-title {
    font-size: 30px;
    font-weight: 800;
    margin: 10px 0 4px 0;
    color: #ffffff;
}
.materi-subtitle {
    font-size: 15px;
    color: #a8b2d1;
    margin: 0;
}

.materi-card {
    background: #ffffff;
    border-radius: 10px;
    padding: 22px 28px;
    margin: 18px 0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    border-left: 4px solid #e94560;
}
.materi-card-title {
    font-size: 20px;
    font-weight: 700;
    color: #1a1a2e;
    margin: 0 0 10px 0;
    padding-bottom: 8px;
    border-bottom: 2px solid #f0f0f5;
}

.materi-analogi {
    display: flex;
    background: #f0f4ff;
    border-radius: 10px;
    padding: 14px 18px;
    margin: 12px 0;
    border-left: 5px solid #4a6cf7;
    gap: 12px;
    align-items: flex-start;
}
.materi-analogi-icon {
    background: #4a6cf7;
    color: #ffffff;
    font-weight: 700;
    font-size: 12px;
    padding: 2px 12px;
    border-radius: 6px;
    min-width: 40px;
    text-align: center;
    letter-spacing: 0.5px;
    flex-shrink: 0;
}
.materi-analogi-text {
    flex: 1;
}
.materi-analogi-text ul {
    margin: 4px 0 0 0;
    padding-left: 20px;
}
.materi-analogi-text li {
    margin-bottom: 3px;
}

.materi-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    margin: 8px 0;
}
.materi-feature {
    background: #f8f9fc;
    border-radius: 10px;
    padding: 16px 18px;
    border: 1px solid #e8ecf4;
    transition: transform 0.2s, box-shadow 0.2s;
}
.materi-feature:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
}
.materi-feature-icon {
    display: inline-block;
    background: #e94560;
    color: #ffffff;
    font-weight: 700;
    font-size: 13px;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    text-align: center;
    line-height: 28px;
}
.materi-feature h3 {
    font-size: 16px;
    margin: 6px 0 4px 0;
    color: #1a1a2e;
}
.materi-feature p {
    font-size: 13.5px;
    color: #444444;
    margin: 4px 0;
}
.materi-feature strong {
    color: #1a1a2e;
}

.materi-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13.5px;
    margin: 10px 0;
    border-radius: 8px;
    overflow: hidden;
}
.materi-table thead {
    background: #1a1a2e;
}
.materi-table thead th {
    padding: 12px 16px;
    text-align: left;
    font-weight: 600;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #f0f4ff;
    border-bottom: 2px solid #e94560;
}
.materi-table tbody tr {
    border-bottom: 1px solid #e8ecf4;
    transition: background 0.15s;
}
.materi-table tbody tr:nth-child(even) {
    background: #fafbfc;
}
.materi-table tbody tr:hover {
    background: #f0f4ff;
}
.materi-table tbody td {
    padding: 10px 14px;
    vertical-align: top;
    text-align: left;
    color: #2d3436;
}

.materi-table-compare thead {
    background: #2d3436;
}
.materi-table-compare thead th {
    padding: 12px 16px;
    text-align: left;
    font-weight: 700;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #ffffff;
    border-bottom: 2px solid #e94560;
}
.materi-table-compare tbody td {
    padding: 10px 14px;
    vertical-align: top;
    text-align: left;
    color: #2d3436;
}
.materi-table-compare tbody td:first-child {
    font-weight: 600;
    background: #f8f9fc;
}

.materi-tag {
    display: inline-block;
    padding: 2px 12px;
    border-radius: 14px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.3px;
}
.materi-tag.game {
    background: #e94560;
    color: #ffffff;
}
.materi-tag.app {
    background: #4a6cf7;
    color: #ffffff;
}
.materi-tag.os {
    background: #2d3436;
    color: #ffffff;
}
.materi-tag.ai {
    background: #00b894;
    color: #ffffff;
}
.materi-tag.embed {
    background: #fdcb6e;
    color: #2d3436;
}

.materi-code-wrap {
    position: relative;
    background: #1a1a2e;
    border-radius: 10px;
    margin: 12px 0;
    overflow: hidden;
}
.materi-code-header {
    display: flex;
    align-items: center;
    padding: 8px 16px;
    background: #23233a;
    border-bottom: 1px solid #33334a;
}
.materi-code-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    margin-right: 6px;
}
.materi-code-dot.red {
    background: #ff5f56;
}
.materi-code-dot.yellow {
    background: #ffbd2e;
}
.materi-code-dot.green {
    background: #27c93f;
}
.materi-code {
    padding: 16px 20px;
    margin: 0;
    font-family: 'Cascadia Code', 'JetBrains Mono', 'Consolas', monospace;
    font-size: 13px;
    line-height: 1.8;
    overflow-x: auto;
    background: #1a1a2e;
    color: #e0e0e0;
}
.materi-code .kw {
    color: #c678dd;
}
.materi-code .str {
    color: #98c379;
}
.materi-code .num {
    color: #d19a66;
}
.materi-code .cmt {
    color: #7f848b;
    font-style: italic;
}
.materi-code .fn {
    color: #61afef;
}
.materi-copy-btn {
    position: absolute;
    top: 8px;
    right: 12px;
    background: rgba(255,255,255,0.08);
    color: #aaaaaa;
    border: none;
    padding: 3px 14px;
    border-radius: 6px;
    font-size: 12px;
    cursor: pointer;
    transition: 0.2s;
}
.materi-copy-btn:hover {
    background: rgba(255,255,255,0.16);
    color: #ffffff;
}

.materi-output {
    background: #f0f4ff;
    border: 1px dashed #4a6cf7;
    border-radius: 8px;
    padding: 12px 18px;
    margin: 10px 0;
}
.materi-output pre {
    margin: 4px 0;
    font-family: 'Consolas', monospace;
    font-size: 13.5px;
    color: #1a1a2e;
    background: transparent;
}
.materi-output small {
    color: #666;
    font-size: 12px;
}

.materi-struktur-item {
    display: flex;
    gap: 14px;
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f5;
}
.materi-struktur-item:last-child {
    border-bottom: none;
}
.materi-struktur-num {
    background: #e94560;
    color: #ffffff;
    font-weight: 700;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    text-align: center;
    line-height: 26px;
    font-size: 13px;
    flex-shrink: 0;
}
.materi-struktur-item strong {
    display: block;
    color: #1a1a2e;
}
.materi-struktur-item span {
    color: #555555;
    font-size: 13.5px;
}
.materi-struktur-example {
    display: block;
    font-size: 12.5px;
    color: #4a6cf7;
    font-family: 'Consolas', monospace;
    margin-top: 2px;
}

.materi-aturan-item {
    display: flex;
    gap: 14px;
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f5;
}
.materi-aturan-item:last-child {
    border-bottom: none;
}
.materi-aturan-icon {
    background: #4a6cf7;
    color: #ffffff;
    font-weight: 700;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    text-align: center;
    line-height: 26px;
    font-size: 13px;
    flex-shrink: 0;
}
.materi-aturan-item strong {
    display: block;
    color: #1a1a2e;
}
.materi-aturan-item span {
    color: #555555;
    font-size: 13.5px;
}

.materi-tip {
    display: flex;
    background: #fff8e1;
    border-radius: 10px;
    padding: 14px 18px;
    margin: 12px 0;
    border-left: 5px solid #ffb300;
    gap: 12px;
    align-items: flex-start;
}
.materi-tip-icon {
    background: #ffb300;
    color: #ffffff;
    font-weight: 700;
    font-size: 12px;
    padding: 2px 12px;
    border-radius: 6px;
    min-width: 40px;
    text-align: center;
    flex-shrink: 0;
}
.materi-tip-content {
    flex: 1;
}

.materi-ringkasan {
    background: #e8ecf4;
    border-radius: 10px;
    padding: 16px 22px;
    margin: 16px 0;
}
.materi-ringkasan h3 {
    font-size: 17px;
    margin: 0 0 8px 0;
    color: #1a1a2e;
}
.materi-ringkasan ul {
    margin: 4px 0;
    padding-left: 20px;
}
.materi-ringkasan li {
    margin-bottom: 4px;
    color: #333333;
}

.materi-latihan {
    background: #f0f7ff;
    border-radius: 10px;
    padding: 16px 22px;
    margin: 16px 0;
    border: 1px solid #d6e4ff;
}
.materi-latihan h3 {
    font-size: 17px;
    margin: 0 0 8px 0;
    color: #1a1a2e;
}
.materi-latihan ol {
    margin: 4px 0;
    padding-left: 22px;
}
.materi-latihan li {
    margin-bottom: 4px;
    color: #333333;
}

@media (max-width: 600px) {
    .materi-container {
        padding: 12px;
    }
    .materi-header {
        padding: 20px 18px;
        margin: -12px -12px 0 -12px;
    }
    .materi-title {
        font-size: 22px;
    }
    .materi-grid-2 {
        grid-template-columns: 1fr;
    }
    .materi-card {
        padding: 16px 18px;
    }
    .materi-table {
        font-size: 12px;
    }
    .materi-table thead th,
    .materi-table tbody td {
        padding: 6px 10px;
    }
    .materi-code {
        font-size: 12px;
        padding: 12px 14px;
    }
}
</style>
CSS;
    }

    private function modul1(): string
    {
        return $this->getCss() . <<<HTML
<div class="materi-container">
    <div class="materi-header">
        <div class="materi-badge">MODUL 1</div>
        <h1 class="materi-title">Apa Itu C++?</h1>
        <p class="materi-subtitle">Kenali bahasa pemrograman yang digunakan di dunia nyata</p>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Apa Itu C++?</h2>
        <p><strong>C++ adalah bahasa pemrograman</strong> yang diciptakan oleh <strong>Bjarne Stroustrup</strong> di Bell Labs pada tahun <strong>1983</strong>.</p>

        <div class="materi-analogi">
            <div class="materi-analogi-icon">INFO</div>
            <div class="materi-analogi-text">
                <strong>Bayangkan C++ seperti mesin mobil balap:</strong>
                <ul>
                    <li><strong>Super cepat</strong> - bisa melaju dengan kecepatan tinggi (eksekusi cepat)</li>
                    <li><strong>Dapat dikendalikan penuh</strong> - kamu bisa mengatur semua bagiannya (kontrol penuh)</li>
                    <li><strong>Serbaguna</strong> - bisa dipakai di jalan raya, sirkuit, atau off-road (banyak aplikasi)</li>
                </ul>
            </div>
        </div>

        <p>C++ adalah <strong>perkembangan dari bahasa C</strong>. Kalau C seperti sepeda motor, maka C++ adalah mobil yang lebih canggih dengan fitur-fitur modern seperti <strong>Object-Oriented Programming (OOP)</strong>.</p>

        <p>Nama C++ sendiri berasal dari operator <code>++</code> di C yang artinya tambah satu. Jadi C++ berarti C yang ditingkatkan.</p>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Kenapa C++ Itu Keren?</h2>
        <div class="materi-grid-2">
            <div class="materi-feature">
                <div class="materi-feature-icon">1</div>
                <h3>Sangat Cepat</h3>
                <p>C++ seperti mobil balap - sangat cepat. Karena kodenya langsung diterjemahkan ke bahasa mesin yang dimengerti komputer tanpa perantara.</p>
                <p><strong>Contoh:</strong> Program game yang butuh respons cepat (di bawah 1/60 detik) menggunakan C++.</p>
            </div>
            <div class="materi-feature">
                <div class="materi-feature-icon">2</div>
                <h3>Kontrol Penuh</h3>
                <p>Kamu bisa mengatur memori komputer sendiri, seperti mengatur isi lemari sesuai keinginan. Ini penting untuk aplikasi yang butuh efisiensi.</p>
                <p><strong>Contoh:</strong> Aplikasi edit video yang membutuhkan pengaturan memori detail.</p>
            </div>
            <div class="materi-feature">
                <div class="materi-feature-icon">3</div>
                <h3>Serbaguna</h3>
                <p>Bisa dipakai untuk membuat game, aplikasi desktop, sistem operasi, sampai robot.</p>
                <p><strong>Contoh:</strong> Dari game Mobile Legends sampai sistem operasi Windows.</p>
            </div>
            <div class="materi-feature">
                <div class="materi-feature-icon">4</div>
                <h3>Laris di Dunia Kerja</h3>
                <p>Banyak perusahaan besar seperti Google, Microsoft, Sony, dan Unreal Engine menggunakan C++.</p>
                <p><strong>Contoh:</strong> Gaji programmer C++ termasuk yang tertinggi di industri teknologi.</p>
            </div>
        </div>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">C++ Dipakai di Mana?</h2>
        <table class="materi-table table-mobile-card">
            <thead>
                <tr>
                    <th>Bidang</th>
                    <th>Contoh</th>
                    <th>Penjelasan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="materi-tag game">Game</span></td>
                    <td>Mobile Legends, Free Fire, GTA V</td>
                    <td>Game membutuhkan performa tinggi dan C++ adalah pilihan utama karena kecepatannya</td>
                </tr>
                <tr>
                    <td><span class="materi-tag app">Aplikasi Desktop</span></td>
                    <td>Google Chrome, Microsoft Word, Photoshop</td>
                    <td>Aplikasi desktop besar menggunakan C++ untuk kecepatan dan efisiensi</td>
                </tr>
                <tr>
                    <td><span class="materi-tag os">Sistem Operasi</span></td>
                    <td>Windows, macOS, Linux</td>
                    <td>Sistem operasi komputer kamu dibuat dengan C++</td>
                </tr>
                <tr>
                    <td><span class="materi-tag ai">Robot & AI</span></td>
                    <td>Robot industri, kendaraan otonom</td>
                    <td>Robot dan kecerdasan buatan butuh kecepatan tinggi dan kontrol perangkat keras</td>
                </tr>
                <tr>
                    <td><span class="materi-tag embed">Embedded System</span></td>
                    <td>Mikrokontroler, perangkat IoT</td>
                    <td>C++ digunakan di perangkat dengan sumber daya terbatas</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">C++ vs Bahasa Lain</h2>
        <table class="materi-table materi-table-compare table-mobile-card">
            <thead>
                <tr>
                    <th>Aspek</th>
                    <th>C++</th>
                    <th>Python</th>
                    <th>JavaScript</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Kecepatan</td>
                    <td>Sangat Cepat</td>
                    <td>Lambat</td>
                    <td>Sedang</td>
                </tr>
                <tr>
                    <td>Kemudahan Belajar</td>
                    <td>Sulit</td>
                    <td>Mudah</td>
                    <td>Sedang</td>
                </tr>
                <tr>
                    <td>Kontrol Memori</td>
                    <td>Manual</td>
                    <td>Otomatis</td>
                    <td>Otomatis</td>
                </tr>
                <tr>
                    <td>Digunakan Untuk</td>
                    <td>Game, OS, Aplikasi</td>
                    <td>AI, Data Science</td>
                    <td>Web</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="materi-tip">
        <div class="materi-tip-icon">TIP</div>
        <div class="materi-tip-content">
            <strong>Tips untuk Pemula:</strong><br>
            C++ memang lebih sulit daripada Python atau JavaScript, tapi kalau kamu sudah bisa C++, bahasa lain akan terasa lebih mudah. Ini seperti belajar naik mobil manual - setelah itu mobil matic terasa sangat gampang. Jangan menyerah, semua programmer hebat juga pernah menjadi pemula.
        </div>
    </div>

    <div class="materi-ringkasan">
        <h3>Ringkasan</h3>
        <ul>
            <li><strong>C++</strong> adalah bahasa pemrograman yang cepat dan powerful</li>
            <li><strong>Dibuat oleh</strong> Bjarne Stroustrup tahun 1983</li>
            <li><strong>Kelebihan:</strong> cepat, kontrol penuh, serbaguna, banyak dipakai</li>
            <li><strong>Digunakan untuk:</strong> game, aplikasi, sistem operasi, robot, AI</li>
            <li><strong>C++</strong> adalah perkembangan dari bahasa C dengan tambahan fitur OOP</li>
        </ul>
    </div>

    <div class="materi-latihan">
        <h3>Pertanyaan untuk Latihan</h3>
        <ol>
            <li>Siapa pencipta bahasa pemrograman C++?</li>
            <li>Sebutkan 3 bidang yang menggunakan C++!</li>
            <li>Apa perbedaan utama antara C dan C++?</li>
            <li>Mengapa C++ dikatakan memiliki performa tinggi?</li>
            <li>Sebutkan contoh software yang dibuat dengan C++!</li>
        </ol>
    </div>
</div>
HTML;
    }

    private function modul2(): string
    {
        return $this->getCss() . <<<'HTML'
<div class="materi-container">
    <div class="materi-header">
        <div class="materi-badge">MODUL 2</div>
        <h1 class="materi-title">Struktur Program C++</h1>
        <p class="materi-subtitle">Kenali kerangka dasar setiap program C++</p>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Kerangka Dasar Program C++</h2>
        <p>Setiap program C++ punya <strong>struktur dasar</strong> yang harus diikuti. Anggap saja seperti <strong>resep masakan</strong> - ada bahan-bahan dan langkah-langkah yang harus diikuti.</p>

        <div class="materi-struktur-item">
            <span class="materi-struktur-num">1</span>
            <div>
                <strong>#include</strong>
                <span>Memanggil bahan (library) yang dibutuhkan</span>
                <span class="materi-struktur-example">Contoh: #include <iostream></span>
            </div>
        </div>
        <div class="materi-struktur-item">
            <span class="materi-struktur-num">2</span>
            <div>
                <strong>using namespace std</strong>
                <span>Biar gak ribet nulis std:: setiap kali</span>
                <span class="materi-struktur-example">Contoh: using namespace std;</span>
            </div>
        </div>
        <div class="materi-struktur-item">
            <span class="materi-struktur-num">3</span>
            <div>
                <strong>int main()</strong>
                <span>Pintu masuk program - semua program mulai dari sini</span>
                <span class="materi-struktur-example">Contoh: int main() { }</span>
            </div>
        </div>
        <div class="materi-struktur-item">
            <span class="materi-struktur-num">4</span>
            <div>
                <strong>Statement</strong>
                <span>Perintah-perintah yang dijalankan di dalam kurung kurawal { }</span>
                <span class="materi-struktur-example">Contoh: cout << "Hello";</span>
            </div>
        </div>
        <div class="materi-struktur-item">
            <span class="materi-struktur-num">5</span>
            <div>
                <strong>return 0</strong>
                <span>Memberi tahu komputer bahwa program selesai dengan sukses</span>
                <span class="materi-struktur-example">Contoh: return 0;</span>
            </div>
        </div>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Program Hello World</h2>
        <p>Ini adalah program pertama yang biasanya dibuat oleh semua programmer:</p>

        <div class="materi-code-wrap">
            <div class="materi-code-header">
                <span class="materi-code-dot red"></span>
                <span class="materi-code-dot yellow"></span>
                <span class="materi-code-dot green"></span>
                <span style="margin-left: 10px; font-size: 12px; color: #888;">hello.cpp</span>
            </div>
            <button class="materi-copy-btn" onclick="materiCopyCode(this)">Salin</button>
            <pre class="materi-code"><span class="cmt">// Program pertama: Halo Dunia!</span>
<span class="kw">#include</span> <span class="str"><iostream></span>   <span class="cmt">// Memanggil library input/output</span>
<span class="kw">using namespace</span> std;          <span class="cmt">// Biar gak ribet nulis std::</span>

<span class="kw">int</span> <span class="fn">main</span>() {                      <span class="cmt">// Pintu masuk program</span>
    cout <span class="kw"><<</span> <span class="str">"Hello, World!"</span>;   <span class="cmt">// Cetak teks ke layar</span>
    <span class="kw">return</span> <span class="num">0</span>;                   <span class="cmt">// Program selesai sukses</span>
}</pre>
        </div>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Penjelasan Sederhana</h2>
        <table class="materi-table table-penjelasan">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Penjelasan Sederhana</th>
                    <th>Bayangkan Seperti...</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>#include <iostream></code></td>
                    <td>Memanggil paket untuk menampilkan dan membaca teks</td>
                    <td>Seperti mengambil panci dan wajan sebelum memasak</td>
                </tr>
                <tr>
                    <td><code>using namespace std;</code></td>
                    <td>Biar bisa nulis <code>cout</code> tanpa harus <code>std::cout</code></td>
                    <td>Seperti memperkenalkan teman agar bisa dipanggil dengan nama depan saja</td>
                </tr>
                <tr>
                    <td><code>int main() { }</code></td>
                    <td>Fungsi utama - program akan mulai dari sini. Wajib ada!</td>
                    <td>Seperti pintu depan rumah - semua masuk lewat sini</td>
                </tr>
                <tr>
                    <td><code>cout << "..."</code></td>
                    <td>Menampilkan teks ke layar (cetak output)</td>
                    <td>Seperti berbicara ke pengguna melalui layar</td>
                </tr>
                <tr>
                    <td><code>return 0;</code></td>
                    <td>Memberi tahu komputer program selesai dengan sukses</td>
                    <td>Seperti salaman setelah selesai bekerja</td>
                </tr>
                <tr>
                    <td><code>// ...</code></td>
                    <td>Catatan untuk diri sendiri - tidak dieksekusi oleh komputer</td>
                    <td>Seperti catatan tempel di buku</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Penjelasan: using namespace std</h2>
        <div class="materi-tip">
            <div class="materi-tip-icon">INFO</div>
            <div class="materi-tip-content">
                <strong>Bayangkan seperti ini:</strong><br>
                <code>std::</code> seperti nama keluarga dari fungsi-fungsi di C++.<br>
                Dengan <code>using namespace std;</code>, kamu bilang ke komputer: Mulai sekarang, kalau aku panggil <code>cout</code>, maksudnya <code>std::cout</code>, ya!
            </div>
        </div>

        <p><strong>Tanpa using namespace std (ribet):</strong></p>
        <div class="materi-code-wrap">
            <pre class="materi-code"><span class="kw">#include</span> <span class="str"><iostream></span>

<span class="kw">int</span> <span class="fn">main</span>() {
    std::cout <span class="kw"><<</span> <span class="str">"Hello"</span>;  <span class="cmt">// Harus tulis std:: setiap kali</span>
    std::cout <span class="kw"><<</span> std::endl;
    <span class="kw">return</span> <span class="num">0</span>;
}</pre>
        </div>

        <p><strong>Dengan using namespace std (lebih simpel):</strong></p>
        <div class="materi-code-wrap">
            <pre class="materi-code"><span class="kw">#include</span> <span class="str"><iostream></span>
<span class="kw">using namespace</span> std;          <span class="cmt">// Cukup tulis sekali</span>

<span class="kw">int</span> <span class="fn">main</span>() {
    cout <span class="kw"><<</span> <span class="str">"Hello"</span>;   <span class="cmt">// Gak perlu std::</span>
    cout <span class="kw"><<</span> endl;
    <span class="kw">return</span> <span class="num">0</span>;
}</pre>
        </div>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Aturan Penting (Wajib Diingat!)</h2>
        <div class="materi-aturan-item">
            <span class="materi-aturan-icon">1</span>
            <div>
                <strong>Setiap perintah WAJIB diakhiri dengan titik koma (;)</strong>
                <span>Lupa titik koma = error! Ini salah satu error paling sering di C++.</span>
            </div>
        </div>
        <div class="materi-aturan-item">
            <span class="materi-aturan-icon">2</span>
            <div>
                <strong>C++ membedakan huruf besar dan kecil</strong>
                <span><code>cout</code> berbeda dengan <code>Cout</code> atau <code>COUT</code></span>
            </div>
        </div>
        <div class="materi-aturan-item">
            <span class="materi-aturan-icon">3</span>
            <div>
                <strong>Catatan satu baris</strong> pakai <code>//</code>
                <span>Semua yang ditulis setelah // tidak akan dieksekusi</span>
            </div>
        </div>
        <div class="materi-aturan-item">
            <span class="materi-aturan-icon">4</span>
            <div>
                <strong>Catatan panjang</strong> pakai <code>/* ... */</code>
                <span>Bisa untuk beberapa baris sekaligus</span>
            </div>
        </div>
        <div class="materi-aturan-item">
            <span class="materi-aturan-icon">5</span>
            <div>
                <strong>Kurung kurawal { }</strong> menandakan blok kode
                <span>Semua perintah di dalam { } adalah satu kesatuan</span>
            </div>
        </div>
    </div>

    <div class="materi-tip">
        <div class="materi-tip-icon">TIP</div>
        <div class="materi-tip-content">
            <strong>Tips:</strong><br>
            Biasakan menulis kode dengan rapi dan terstruktur. Gunakan indentasi (tab/spasi) untuk menunjukkan hierarki kode. Kode yang rapi membantu kamu dan orang lain memahami program dengan lebih mudah.
        </div>
    </div>

    <div class="materi-ringkasan">
        <h3>Ringkasan</h3>
        <ul>
            <li><strong>#include</strong> untuk memanggil library</li>
            <li><strong>using namespace std</strong> untuk mempermudah penulisan</li>
            <li><strong>int main()</strong> adalah fungsi utama yang wajib ada</li>
            <li><strong>cout <<</strong> untuk menampilkan output</li>
            <li><strong>return 0</strong> untuk menandakan program sukses</li>
            <li>Setiap statement diakhiri dengan <strong>titik koma (;)</strong></li>
            <li>Komentar menggunakan <strong>//</strong> atau <strong>/* */</strong></li>
        </ul>
    </div>

    <div class="materi-latihan">
        <h3>Pertanyaan untuk Latihan</h3>
        <ol>
            <li>Apa fungsi dari #include <iostream>?</li>
            <li>Mengapa kita menggunakan using namespace std?</li>
            <li>Apa yang terjadi jika kita lupa menulis titik koma?</li>
            <li>Apa perbedaan antara cout dan return 0?</li>
            <li>Tuliskan struktur dasar program C++!</li>
        </ol>
    </div>
</div>
HTML;
    }

    private function modul3(): string
    {
        return $this->getCss() . <<<'HTML'
<div class="materi-container">
    <div class="materi-header">
        <div class="materi-badge">MODUL 3</div>
        <h1 class="materi-title">Variabel & Tipe Data</h1>
        <p class="materi-subtitle">Belajar menyimpan berbagai jenis data di program</p>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Apa Itu Variabel?</h2>
        <p><strong>Variabel</strong> adalah tempat untuk menyimpan data di program. Bayangkan seperti <strong>kotak penyimpanan</strong>:</p>
        <ul>
            <li><strong>Nama</strong> - label di kotak (contoh: <code>umur</code>, <code>nama</code>)</li>
            <li><strong>Tipe Data</strong> - jenis barang yang bisa disimpan (contoh: angka, teks)</li>
            <li><strong>Nilai</strong> - isi kotak (contoh: <code>17</code>, <code>"Budi"</code>)</li>
        </ul>

        <div class="materi-analogi">
            <div class="materi-analogi-icon">INFO</div>
            <div class="materi-analogi-text">
                <strong>Analogi Sederhana:</strong><br>
                Variabel seperti <strong>lemari dengan label</strong>. Kamu punya lemari berlabel Buku, kamu hanya boleh menyimpan buku di situ. Kalau labelnya Pakaian, kamu simpan pakaian. Begitu juga dengan variabel - tipe data menentukan jenis data yang bisa disimpan.
            </div>
        </div>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Tipe Data Dasar C++</h2>
        <table class="materi-table">
            <thead>
                <tr>
                    <th>Tipe</th>
                    <th>Kegunaan</th>
                    <th>Contoh</th>
                    <th>Ukuran Memori</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>int</code></td>
                    <td>Bilangan bulat (tanpa koma)</td>
                    <td><code>10, -5, 0, 1000</code></td>
                    <td>4 byte</td>
                </tr>
                <tr>
                    <td><code>float</code></td>
                    <td>Bilangan desimal (koma)</td>
                    <td><code>3.14, 1.5, -0.75</code></td>
                    <td>4 byte</td>
                </tr>
                <tr>
                    <td><code>double</code></td>
                    <td>Desimal lebih presisi (lebih akurat)</td>
                    <td><code>3.14159265, 2.71828</code></td>
                    <td>8 byte</td>
                </tr>
                <tr>
                    <td><code>char</code></td>
                    <td>Satu huruf/karakter</td>
                    <td><code>'A', 'z', '9', '#'</code></td>
                    <td>1 byte</td>
                </tr>
                <tr>
                    <td><code>string</code></td>
                    <td>Teks/kata (kumpulan karakter)</td>
                    <td><code>"Halo", "C++", "SMA"</code></td>
                    <td>Dinamis</td>
                </tr>
                <tr>
                    <td><code>bool</code></td>
                    <td>Nilai kebenaran (Benar atau Salah)</td>
                    <td><code>true, false</code></td>
                    <td>1 byte</td>
                </tr>
            </tbody>
        </table>
        <div class="materi-tip">
            <div class="materi-tip-icon">INFO</div>
            <div class="materi-tip-content">
                <strong>Catatan:</strong> <code>string</code> butuh <code>#include <string></code> di atas program! Ini karena string bukan tipe data bawaan C++ (berbeda dengan int, float, char, bool yang sudah bawaan).
            </div>
        </div>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Cara Membuat Variabel</h2>
        <p>Format: <code>tipe_data nama_variabel = nilai;</code></p>

        <div class="materi-code-wrap">
            <div class="materi-code-header">
                <span class="materi-code-dot red"></span>
                <span class="materi-code-dot yellow"></span>
                <span class="materi-code-dot green"></span>
                <span style="margin-left: 10px; font-size: 12px; color: #888;">variabel.cpp</span>
            </div>
            <button class="materi-copy-btn" onclick="materiCopyCode(this)">Salin</button>
            <pre class="materi-code"><span class="kw">#include</span> <span class="str"><iostream></span>
<span class="kw">#include</span> <span class="str"><string></span>    <span class="cmt">// Untuk tipe data string</span>
<span class="kw">using namespace</span> std;

<span class="kw">int</span> <span class="fn">main</span>() {
    <span class="kw">int</span>    umur       = <span class="num">17</span>;        <span class="cmt">// Bilangan bulat</span>
    <span class="kw">double</span> nilaiUjian = <span class="num">89.5</span>;     <span class="cmt">// Nilai desimal</span>
    <span class="kw">string</span> nama       = <span class="str">"Budi"</span>;      <span class="cmt">// Teks</span>
    <span class="kw">bool</span>   lulus      = <span class="kw">true</span>;        <span class="cmt">// Benar atau salah</span>
    <span class="kw">char</span>   grade      = <span class="str">'A'</span>;         <span class="cmt">// Satu karakter</span>

    <span class="cmt">// Tampilkan semua variabel</span>
    cout <span class="kw"><<</span> <span class="str">"Nama: "</span> <span class="kw"><<</span> nama <span class="kw"><<</span> endl;
    cout <span class="kw"><<</span> <span class="str">"Umur: "</span> <span class="kw"><<</span> umur <span class="kw"><<</span> <span class="str">" tahun"</span> <span class="kw"><<</span> endl;
    cout <span class="kw"><<</span> <span class="str">"Nilai: "</span> <span class="kw"><<</span> nilaiUjian <span class="kw"><<</span> endl;
    cout <span class="kw"><<</span> <span class="str">"Lulus: "</span> <span class="kw"><<</span> lulus <span class="kw"><<</span> endl;
    cout <span class="kw"><<</span> <span class="str">"Grade: "</span> <span class="kw"><<</span> grade <span class="kw"><<</span> endl;

    <span class="kw">return</span> <span class="num">0</span>;
}</pre>
        </div>

        <div class="materi-output">
            <strong>Output:</strong>
            <pre>Nama: Budi
Umur: 17 tahun
Nilai: 89.5
Lulus: 1
Grade: A</pre>
            <small>Catatan: bool ditampilkan sebagai 1 (true) atau 0 (false)</small>
        </div>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Aturan Penamaan Variabel</h2>
        <div class="materi-aturan-item">
            <span class="materi-aturan-icon">1</span>
            <div>
                <strong>Dimulai dengan huruf atau underscore (_)</strong>
                <span>Contoh: <code>nama</code>, <code>_nilai</code>, <code>umur</code></span>
            </div>
        </div>
        <div class="materi-aturan-item">
            <span class="materi-aturan-icon">2</span>
            <div>
                <strong>Hanya boleh huruf, angka, dan underscore</strong>
                <span>Contoh: <code>nilaiUjian</code>, <code>angka1</code>, <code>_total</code></span>
            </div>
        </div>
        <div class="materi-aturan-item">
            <span class="materi-aturan-icon">3</span>
            <div>
                <strong>Tidak boleh sama dengan kata kunci C++</strong>
                <span>Kata kunci: <code>int</code>, <code>if</code>, <code>return</code>, <code>class</code>, <code>for</code>, dll.</span>
            </div>
        </div>
        <div class="materi-aturan-item">
            <span class="materi-aturan-icon">4</span>
            <div>
                <strong>Bersifat case-sensitive (membedakan besar/kecil)</strong>
                <span><code>Nama</code> berbeda dengan <code>nama</code> atau <code>NAMA</code></span>
            </div>
        </div>

        <p><strong>Contoh yang BENAR:</strong> <code>nilaiUjian</code>, <code>_nama</code>, <code>umur2</code>, <code>totalBelanja</code></p>
        <p><strong>Contoh yang SALAH:</strong> <code>2nilai</code> (dimulai angka), <code>nama-siswa</code> (pakai strip), <code>int</code> (kata kunci)</p>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Konstanta</h2>
        <p><strong>Konstanta</strong> adalah variabel yang nilainya <strong>tidak bisa diubah</strong> setelah ditetapkan.</p>

        <div class="materi-code-wrap">
            <pre class="materi-code"><span class="kw">const</span> <span class="kw">double</span> PI = <span class="num">3.14159</span>;  <span class="cmt">// Nilai PI tidak bisa diubah</span>
<span class="kw">const</span> <span class="kw">int</span> MAKSIMAL = <span class="num">100</span>;    <span class="cmt">// Nilai maksimal</span>

<span class="cmt">// PI = 3.14;  // ERROR! Tidak bisa mengubah konstanta</span></pre>
        </div>

        <p><strong>Kapan pakai konstanta?</strong> Untuk nilai yang memang tetap, seperti:</p>
        <ul>
            <li>Nilai phi (3.14159)</li>
            <li>Kecepatan cahaya</li>
            <li>Jumlah maksimal data</li>
            <li>Kode status error</li>
        </ul>
    </div>

    <div class="materi-tip">
        <div class="materi-tip-icon">TIP</div>
        <div class="materi-tip-content">
            <strong>Tips Memilih Tipe Data:</strong><br>
            - Untuk umur, jumlah, hitungan -> pakai <code>int</code><br>
            - Untuk nilai ujian, suhu, desimal -> pakai <code>double</code><br>
            - Untuk nama, alamat, teks -> pakai <code>string</code><br>
            - Untuk jawaban ya/tidak, status -> pakai <code>bool</code><br>
            - Untuk satu karakter -> pakai <code>char</code>
        </div>
    </div>

    <div class="materi-ringkasan">
        <h3>Ringkasan</h3>
        <ul>
            <li><strong>Variabel</strong> adalah tempat menyimpan data dengan nama dan tipe tertentu</li>
            <li><strong>Tipe data dasar:</strong> int, float, double, char, string, bool</li>
            <li>Format deklarasi: <code>tipe_data nama = nilai;</code></li>
            <li><strong>Konstanta</strong> (const) nilainya tidak bisa diubah</li>
            <li>Nama variabel harus dimulai huruf/underscore, hanya huruf/angka/underscore</li>
        </ul>
    </div>

    <div class="materi-latihan">
        <h3>Pertanyaan untuk Latihan</h3>
        <ol>
            <li>Apa perbedaan antara int dan double?</li>
            <li>Mengapa kita perlu menggunakan #include <string>?</li>
            <li>Buatlah variabel untuk menyimpan data seorang siswa: nama, umur, nilai rata-rata, dan status kelulusan!</li>
            <li>Apa yang terjadi jika kita mencoba mengubah nilai konstanta?</li>
            <li>Manakah nama variabel yang valid: <code>2data</code>, <code>data_siswa</code>, <code>data-siswa</code>, <code>if</code>?</li>
        </ol>
    </div>
</div>
HTML;
    }

    private function modul4(): string
    {
        return $this->getCss() . <<<'HTML'
<div class="materi-container">
    <div class="materi-header">
        <div class="materi-badge">MODUL 4</div>
        <h1 class="materi-title">Input & Output</h1>
        <p class="materi-subtitle">Belajar berkomunikasi dengan pengguna program</p>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Input dan Output</h2>
        <p>Dalam C++, ada dua perintah utama untuk berinteraksi dengan pengguna:</p>

        <table class="materi-table">
            <thead>
                <tr>
                    <th>Perintah</th>
                    <th>Fungsi</th>
                    <th>Bisa Dibilang...</th>
                    <th>Contoh</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>cout <<</code></td>
                    <td>Menampilkan ke layar</td>
                    <td>Cetak ini ke layar</td>
                    <td><code>cout << "Halo";</code></td>
                </tr>
                <tr>
                    <td><code>cin >></code></td>
                    <td>Membaca dari keyboard</td>
                    <td>Baca apa yang diketik</td>
                    <td><code>cin >> nama;</code></td>
                </tr>
                <tr>
                    <td><code>endl</code></td>
                    <td>Pindah ke baris baru</td>
                    <td>Enter / ganti baris</td>
                    <td><code>cout << endl;</code></td>
                </tr>
                <tr>
                    <td><code>\n</code></td>
                    <td>Pindah ke baris baru</td>
                    <td>Enter / ganti baris</td>
                    <td><code>cout << "\n";</code></td>
                </tr>
                <tr>
                    <td><code>getline(cin, var)</code></td>
                    <td>Baca satu baris penuh</td>
                    <td>Baca semua sampai tekan Enter</td>
                    <td><code>getline(cin, nome);</code></td>
                </tr>
            </tbody>
        </table>

        <div class="materi-tip">
            <div class="materi-tip-icon">INFO</div>
            <div class="materi-tip-content">
                <strong>Perbedaan endl dan \n:</strong><br>
                <code>endl</code> = pindah baris + mengosongkan buffer (lebih lambat, tapi lebih aman)<br>
                <code>\n</code> = hanya pindah baris (lebih cepat)<br>
                Untuk pemula, gunakan <code>endl</code> karena lebih mudah dipahami.
            </div>
        </div>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Contoh Program dengan Input</h2>
        <p>Program yang meminta data dari pengguna:</p>

        <div class="materi-code-wrap">
            <div class="materi-code-header">
                <span class="materi-code-dot red"></span>
                <span class="materi-code-dot yellow"></span>
                <span class="materi-code-dot green"></span>
                <span style="margin-left: 10px; font-size: 12px; color: #888;">input.cpp</span>
            </div>
            <button class="materi-copy-btn" onclick="materiCopyCode(this)">Salin</button>
            <pre class="materi-code"><span class="kw">#include</span> <span class="str"><iostream></span>
<span class="kw">#include</span> <span class="str"><string></span>
<span class="kw">using namespace</span> std;

<span class="kw">int</span> <span class="fn">main</span>() {
    <span class="kw">string</span> nome;
    <span class="kw">int</span>    umur;
    <span class="kw">double</span> nilai;

    <span class="cmt">// Meminta input dari pengguna</span>
    cout <span class="kw"><<</span> <span class="str">"Masukkan nama: "</span>;
    getline(cin, nome);              <span class="cmt">// Bisa baca spasi (nama lengkap)</span>

    cout <span class="kw"><<</span> <span class="str">"Masukkan umur: "</span>;
    cin <span class="kw">>></span> umur;                  <span class="cmt">// Baca angka</span>

    cout <span class="kw"><<</span> <span class="str">"Masukkan nilai: "</span>;
    cin <span class="kw">>></span> nilai;                 <span class="cmt">// Baca angka desimal</span>

    <span class="cmt">// Tampilkan hasil</span>
    cout <span class="kw"><<</span> <span class="str">"===== DATA SISWA ====="</span> <span class="kw"><<</span> endl;
    cout <span class="kw"><<</span> <span class="str">"Nama  : "</span> <span class="kw"><<</span> nome <span class="kw"><<</span> endl;
    cout <span class="kw"><<</span> <span class="str">"Umur  : "</span> <span class="kw"><<</span> umur <span class="kw"><<</span> <span class="str">" tahun"</span> <span class="kw"><<</span> endl;
    cout <span class="kw"><<</span> <span class="str">"Nilai : "</span> <span class="kw"><<</span> nilai <span class="kw"><<</span> endl;

    <span class="kw">return</span> <span class="num">0</span>;
}</pre>
        </div>

        <div class="materi-output">
            <strong>Contoh Output:</strong>
            <pre>Masukkan nama: Budi Santoso
Masukkan umur: 17
Masukkan nilai: 89.5
===== DATA SISWA =====
Nama  : Budi Santoso
Umur  : 17 tahun
Nilai : 89.5</pre>
        </div>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">cin vs getline</h2>
        <table class="materi-table">
            <thead>
                <tr>
                    <th>Metode</th>
                    <th>Kelebihan</th>
                    <th>Kekurangan</th>
                    <th>Kapan Pakai?</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>cin >></code></td>
                    <td>Mudah dan cepat, langsung ke variabel</td>
                    <td>Berhenti kalau ada spasi (hanya baca satu kata)</td>
                    <td>Untuk angka atau satu kata (contoh: umur, nilai)</td>
                </tr>
                <tr>
                    <td><code>getline(cin, var)</code></td>
                    <td>Bisa baca spasi (satu baris penuh)</td>
                    <td>Harus include <code><string></code></td>
                    <td>Untuk kalimat atau nama lengkap (contoh: alamat, nama)</td>
                </tr>
            </tbody>
        </table>

        <div class="materi-tip">
            <div class="materi-tip-icon">TIP</div>
            <div class="materi-tip-content">
                <strong>Tips Memilih:</strong><br>
                - Pakai <code>getline()</code> kalau mau input yang ada spasi (contoh: nama lengkap)<br>
                - Pakai <code>cin >></code> kalau mau input angka atau satu kata
            </div>
        </div>

        <p><strong>Perhatian:</strong> Jika menggunakan <code>cin >></code> lalu <code>getline()</code>, ada masalah buffer. Solusi: gunakan <code>cin.ignore()</code>.</p>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Memformat Output Angka</h2>
        <p>Untuk mengatur jumlah angka di belakang koma, gunakan <code>#include <iomanip></code>:</p>

        <div class="materi-code-wrap">
            <div class="materi-code-header">
                <span class="materi-code-dot red"></span>
                <span class="materi-code-dot yellow"></span>
                <span class="materi-code-dot green"></span>
                <span style="margin-left: 10px; font-size: 12px; color: #888;">format.cpp</span>
            </div>
            <button class="materi-copy-btn" onclick="materiCopyCode(this)">Salin</button>
            <pre class="materi-code"><span class="kw">#include</span> <span class="str"><iostream></span>
<span class="kw">#include</span> <span class="str"><iomanip></span>     <span class="cmt">// Untuk mengatur format</span>
<span class="kw">using namespace</span> std;

<span class="kw">int</span> <span class="fn">main</span>() {
    <span class="kw">double</span> pi = <span class="num">3.14159265</span>;
    <span class="kw">double</span> nilai = <span class="num">89.5678</span>;

    <span class="cmt">// Tampilkan 2 angka di belakang koma</span>
    cout <span class="kw"><<</span> <span class="str">"Pi = "</span> <span class="kw"><<</span> fixed <span class="kw"><<</span> setprecision(<span class="num">2</span>) <span class="kw"><<</span> pi <span class="kw"><<</span> endl;
    <span class="cmt">// Output: Pi = 3.14</span>

    cout <span class="kw"><<</span> <span class="str">"Nilai = "</span> <span class="kw"><<</span> fixed <span class="kw"><<</span> setprecision(<span class="num">1</span>) <span class="kw"><<</span> nilai <span class="kw"><<</span> endl;
    <span class="cmt">// Output: Nilai = 89.6</span>

    cout <span class="kw"><<</span> <span class="str">"Default = "</span> <span class="kw"><<</span> pi <span class="kw"><<</span> endl;
    <span class="cmt">// Output: Default = 3.14159</span>

    <span class="kw">return</span> <span class="num">0</span>;
}</pre>
        </div>
    </div>

    <div class="materi-tip">
        <div class="materi-tip-icon">TIP</div>
        <div class="materi-tip-content">
            <strong>Tips Debugging:</strong><br>
            - Gunakan <code>cerr</code> untuk menampilkan pesan error<br>
            - Gunakan <code>clog</code> untuk mencatat log program<br>
            - Perhatikan format output agar mudah dibaca oleh pengguna
        </div>
    </div>

    <div class="materi-ringkasan">
        <h3>Ringkasan</h3>
        <ul>
            <li><strong>cout <<</strong> untuk output (menampilkan)</li>
            <li><strong>cin >></strong> untuk input (membaca)</li>
            <li><strong>endl</strong> atau <strong>\n</strong> untuk pindah baris</li>
            <li><strong>getline()</strong> untuk membaca seluruh baris (termasuk spasi)</li>
            <li><strong>#include <iomanip></strong> untuk memformat output</li>
            <li><strong>setprecision()</strong> untuk mengatur angka desimal</li>
        </ul>
    </div>

    <div class="materi-latihan">
        <h3>Pertanyaan untuk Latihan</h3>
        <ol>
            <li>Apa perbedaan antara cin dan getline?</li>
            <li>Kapan sebaiknya menggunakan endl dan kapan menggunakan \n?</li>
            <li>Bagaimana cara menampilkan angka dengan 2 angka di belakang koma?</li>
            <li>Buat program yang meminta nama, alamat, dan umur, lalu menampilkannya!</li>
            <li>Apa fungsi dari #include <iomanip>?</li>
        </ol>
    </div>
</div>
HTML;
    }

    private function modul5(): string
    {
        return $this->getCss() . <<<'HTML'
<div class="materi-container">
    <div class="materi-header">
        <div class="materi-badge">MODUL 5</div>
        <h1 class="materi-title">Kondisi (if/else)</h1>
        <p class="materi-subtitle">Belajar membuat program yang bisa mengambil keputusan</p>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Percabangan if / else</h2>
        <p><strong>Percabangan</strong> membuat program bisa <strong>mengambil keputusan</strong>. Seperti dalam kehidupan sehari-hari:</p>

        <div class="materi-analogi">
            <div class="materi-analogi-icon">CONTOH</div>
            <div class="materi-analogi-text">
                <strong>Contoh Kehidupan Nyata:</strong><br>
                "Jika nilai di atas 75, kamu lulus.<br>
                Jika tidak, kamu tidak lulus."<br><br>
                "Jika hujan, bawa payung.<br>
                Jika tidak, tidak usah bawa payung."
            </div>
        </div>

        <p>Di C++, ada beberapa bentuk percabangan:</p>
        <ul>
            <li><strong>if</strong> - untuk satu kondisi</li>
            <li><strong>if...else</strong> - untuk dua pilihan</li>
            <li><strong>if...else if...else</strong> - untuk banyak pilihan</li>
            <li><strong>switch</strong> - untuk banyak pilihan nilai tetap</li>
        </ul>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Contoh if / else</h2>

        <div class="materi-code-wrap">
            <div class="materi-code-header">
                <span class="materi-code-dot red"></span>
                <span class="materi-code-dot yellow"></span>
                <span class="materi-code-dot green"></span>
                <span style="margin-left: 10px; font-size: 12px; color: #888;">kondisi.cpp</span>
            </div>
            <button class="materi-copy-btn" onclick="materiCopyCode(this)">Salin</button>
            <pre class="materi-code"><span class="kw">#include</span> <span class="str"><iostream></span>
<span class="kw">using namespace</span> std;

<span class="kw">int</span> <span class="fn">main</span>() {
    <span class="kw">int</span> nilai;

    cout <span class="kw"><<</span> <span class="str">"Masukkan nilai: "</span>;
    cin <span class="kw">>></span> nilai;

    <span class="kw">if</span> (nilai >= <span class="num">75</span>) {
        cout <span class="kw"><<</span> <span class="str">"Selamat! Kamu LULUS."</span> <span class="kw"><<</span> endl;
    } <span class="kw">else</span> {
        cout <span class="kw"><<</span> <span class="str">"Maaf, kamu TIDAK LULUS."</span> <span class="kw"><<</span> endl;
    }

    <span class="kw">return</span> <span class="num">0</span>;
}</pre>
        </div>

        <div class="materi-output">
            <strong>Contoh Output 1:</strong>
            <pre>Masukkan nilai: 85
Selamat! Kamu LULUS.</pre>
            <strong>Contoh Output 2:</strong>
            <pre>Masukkan nilai: 60
Maaf, kamu TIDAK LULUS.</pre>
        </div>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Operator Perbandingan</h2>
        <table class="materi-table">
            <thead>
                <tr>
                    <th>Simbol</th>
                    <th>Artinya</th>
                    <th>Contoh</th>
                    <th>Hasil (jika a=5, b=3)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>==</code></td>
                    <td>Sama dengan</td>
                    <td><code>a == b</code></td>
                    <td>false (5 == 3)</td>
                </tr>
                <tr>
                    <td><code>!=</code></td>
                    <td>Tidak sama dengan</td>
                    <td><code>a != b</code></td>
                    <td>true (5 != 3)</td>
                </tr>
                <tr>
                    <td><code>></code></td>
                    <td>Lebih besar</td>
                    <td><code>a > b</code></td>
                    <td>true (5 > 3)</td>
                </tr>
                <tr>
                    <td><code><</code></td>
                    <td>Lebih kecil</td>
                    <td><code>a < b</code></td>
                    <td>false (5 < 3)</td>
                </tr>
                <tr>
                    <td><code>>=</code></td>
                    <td>Lebih besar atau sama</td>
                    <td><code>a >= b</code></td>
                    <td>true (5 >= 3)</td>
                </tr>
                <tr>
                    <td><code><=</code></td>
                    <td>Lebih kecil atau sama</td>
                    <td><code>a <= b</code></td>
                    <td>false (5 <= 3)</td>
                </tr>
            </tbody>
        </table>

        <div class="materi-tip">
            <div class="materi-tip-icon">PERHATIAN</div>
            <div class="materi-tip-content">
                <strong>Jangan Tertukar!</strong><br>
                <code>=</code> itu <strong>mengisi nilai</strong> (contoh: <code>x = 5</code>)<br>
                <code>==</code> itu <strong>membandingkan</strong> (contoh: <code>x == 5</code>)<br>
                Ini adalah kesalahan paling umum di C++!
            </div>
        </div>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Kondisi Berantai (else if)</h2>
        <p>Untuk lebih dari dua pilihan, gunakan <code>else if</code>:</p>

        <div class="materi-code-wrap">
            <button class="materi-copy-btn" onclick="materiCopyCode(this)">Salin</button>
            <pre class="materi-code"><span class="kw">int</span> nilai = <span class="num">85</span>;

<span class="kw">if</span> (nilai >= <span class="num">90</span>) {
    cout <span class="kw"><<</span> <span class="str">"Grade A (Sangat Baik)"</span> <span class="kw"><<</span> endl;
} <span class="kw">else if</span> (nilai >= <span class="num">80</span>) {
    cout <span class="kw"><<</span> <span class="str">"Grade B (Baik)"</span> <span class="kw"><<</span> endl;
} <span class="kw">else if</span> (nilai >= <span class="num">70</span>) {
    cout <span class="kw"><<</span> <span class="str">"Grade C (Cukup)"</span> <span class="kw"><<</span> endl;
} <span class="kw">else if</span> (nilai >= <span class="num">60</span>) {
    cout <span class="kw"><<</span> <span class="str">"Grade D (Kurang)"</span> <span class="kw"><<</span> endl;
} <span class="kw">else</span> {
    cout <span class="kw"><<</span> <span class="str">"Grade E (Gagal)"</span> <span class="kw"><<</span> endl;
}
<span class="cmt">// Output: Grade B (Baik)</span></pre>
        </div>

        <div class="materi-tip">
            <div class="materi-tip-icon">INFO</div>
            <div class="materi-tip-content">
                <strong>Catatan:</strong> Urutan kondisi dalam else if itu PENTING. Program akan memeriksa dari atas ke bawah, dan berhenti di kondisi pertama yang bernilai true.
            </div>
        </div>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Operator Logika</h2>
        <p>Untuk menggabungkan beberapa kondisi:</p>

        <table class="materi-table">
            <thead>
                <tr>
                    <th>Simbol</th>
                    <th>Artinya</th>
                    <th>Contoh</th>
                    <th>Penjelasan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>&&</code></td>
                    <td>DAN</td>
                    <td><code>umur >= 17 && status == "lulus"</code></td>
                    <td>Kedua kondisi harus true</td>
                </tr>
                <tr>
                    <td><code>||</code></td>
                    <td>ATAU</td>
                    <td><code>nilai > 90 || nilai > 80</code></td>
                    <td>Salah satu kondisi true</td>
                </tr>
                <tr>
                    <td><code>!</code></td>
                    <td>BUKAN</td>
                    <td><code>!(nilai < 75)</code></td>
                    <td>Membalik nilai (true jadi false)</td>
                </tr>
            </tbody>
        </table>

        <div class="materi-code-wrap">
            <pre class="materi-code"><span class="kw">int</span> umur = <span class="num">18</span>;
<span class="kw">bool</span> punyaSIM = <span class="kw">true</span>;

<span class="cmt">// Cek apakah bisa mengemudi</span>
<span class="kw">if</span> (umur >= <span class="num">17</span> && punyaSIM == <span class="kw">true</span>) {
    cout <span class="kw"><<</span> <span class="str">"Boleh mengemudi"</span>;
} <span class="kw">else</span> {
    cout <span class="kw"><<</span> <span class="str">"Tidak boleh mengemudi"</span>;
}

<span class="cmt">// Cek apakah bisa masuk (salah satu syarat)</span>
<span class="kw">if</span> (umur >= <span class="num">18</span> || punyaSIM == <span class="kw">true</span>) {
    cout <span class="kw"><<</span> <span class="str">"Boleh masuk"</span>;
}</pre>
        </div>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Switch Case</h2>
        <p><code>switch</code> cocok untuk membandingkan satu variabel dengan banyak nilai tetap:</p>

        <div class="materi-code-wrap">
            <button class="materi-copy-btn" onclick="materiCopyCode(this)">Salin</button>
            <pre class="materi-code"><span class="kw">int</span> pilihan;
cout <span class="kw"><<</span> <span class="str">"Pilih menu (1-3): "</span>;
cin <span class="kw">>></span> pilihan;

<span class="kw">switch</span> (pilihan) {
    <span class="kw">case</span> <span class="num">1</span>:
        cout <span class="kw"><<</span> <span class="str">"Menu 1: Lihat profil"</span> <span class="kw"><<</span> endl;
        <span class="kw">break</span>;
    <span class="kw">case</span> <span class="num">2</span>:
        cout <span class="kw"><<</span> <span class="str">"Menu 2: Edit profil"</span> <span class="kw"><<</span> endl;
        <span class="kw">break</span>;
    <span class="kw">case</span> <span class="num">3</span>:
        cout <span class="kw"><<</span> <span class="str">"Menu 3: Keluar"</span> <span class="kw"><<</span> endl;
        <span class="kw">break</span>;
    <span class="kw">default</span>:
        cout <span class="kw"><<</span> <span class="str">"Pilihan tidak valid"</span> <span class="kw"><<</span> endl;
}</pre>
        </div>

        <div class="materi-tip">
            <div class="materi-tip-icon">INFO</div>
            <div class="materi-tip-content">
                <strong>Perbedaan if-else dan switch:</strong><br>
                - <strong>if-else:</strong> untuk kondisi kompleks (range, boolean, perbandingan)<br>
                - <strong>switch:</strong> untuk nilai diskrit (int, char, enum) - lebih cepat dan rapi
            </div>
        </div>
    </div>

    <div class="materi-tip">
        <div class="materi-tip-icon">TIP</div>
        <div class="materi-tip-content">
            <strong>Tips Menulis Kondisi:</strong><br>
            - Gunakan kurung untuk memperjelas urutan operasi<br>
            - Jangan lupa kurung kurawal { } meskipun hanya satu baris (lebih aman)<br>
            - Perhatikan operator perbandingan (==) vs assignment (=)<br>
            - Untuk banyak kondisi, gunakan else if, bukan if bersarang
        </div>
    </div>

    <div class="materi-ringkasan">
        <h3>Ringkasan</h3>
        <ul>
            <li><strong>if</strong> untuk satu kondisi, <strong>if-else</strong> untuk dua pilihan</li>
            <li><strong>else if</strong> untuk banyak pilihan</li>
            <li><strong>Operator perbandingan:</strong> ==, !=, >, <, >=, <=</li>
            <li><strong>Operator logika:</strong> && (DAN), || (ATAU), ! (BUKAN)</li>
            <li><strong>switch</strong> untuk nilai diskrit, lebih cepat dari if-else</li>
            <li><strong>Ternary (?:)</strong> untuk if-else sederhana</li>
        </ul>
    </div>

    <div class="materi-latihan">
        <h3>Pertanyaan untuk Latihan</h3>
        <ol>
            <li>Apa perbedaan antara = dan == di C++?</li>
            <li>Buat program untuk menentukan grade nilai (A, B, C, D, E)!</li>
            <li>Kapan sebaiknya menggunakan switch daripada if-else?</li>
            <li>Apa output dari: <code>int x = 5; if (x = 10) cout << "A"; else cout << "B";</code></li>
            <li>Jelaskan short-circuit evaluation pada operator && dan ||!</li>
        </ol>
    </div>
</div>
HTML;
    }

    private function modul6(): string
    {
        return $this->getCss() . <<<'HTML'
<div class="materi-container">
    <div class="materi-header">
        <div class="materi-badge">MODUL 6</div>
        <h1 class="materi-title">Perulangan (Loop)</h1>
        <p class="materi-subtitle">Belajar mengulang perintah secara efisien</p>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Apa Itu Perulangan?</h2>
        <p><strong>Perulangan</strong> digunakan untuk menjalankan kode <strong>berulang kali</strong> tanpa harus menulis ulang. Ada 3 jenis di C++:</p>

        <table class="materi-table">
            <thead>
                <tr>
                    <th>Jenis</th>
                    <th>Kapan Dipakai</th>
                    <th>Kayak Apa?</th>
                    <th>Jumlah Eksekusi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>for</code></td>
                    <td>Tahu berapa kali harus diulang</td>
                    <td>"Ulangi 5 kali"</td>
                    <td>Pasti (diketahui)</td>
                </tr>
                <tr>
                    <td><code>while</code></td>
                    <td>Bergantung pada kondisi</td>
                    <td>"Ulangi selama masih..."</td>
                    <td>Bisa 0 kali</td>
                </tr>
                <tr>
                    <td><code>do...while</code></td>
                    <td>Harus dijalankan minimal sekali</td>
                    <td>"Lakukan dulu, baru cek kondisi"</td>
                    <td>Minimal 1 kali</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Perulangan for</h2>
        <p>Pakai kalau kamu tahu <strong>berapa kali</strong> harus diulang:</p>

        <div class="materi-code-wrap">
            <div class="materi-code-header">
                <span class="materi-code-dot red"></span>
                <span class="materi-code-dot yellow"></span>
                <span class="materi-code-dot green"></span>
                <span style="margin-left: 10px; font-size: 12px; color: #888;">forloop.cpp</span>
            </div>
            <button class="materi-copy-btn" onclick="materiCopyCode(this)">Salin</button>
            <pre class="materi-code"><span class="kw">#include</span> <span class="str"><iostream></span>
<span class="kw">using namespace</span> std;

<span class="kw">int</span> <span class="fn">main</span>() {
    <span class="cmt">// Cetak angka 1 sampai 5</span>
    <span class="kw">for</span> (<span class="kw">int</span> i = <span class="num">1</span>; i <= <span class="num">5</span>; i++) {
        cout <span class="kw"><<</span> <span class="str">"Angka ke-"</span> <span class="kw"><<</span> i <span class="kw"><<</span> endl;
    }
    <span class="kw">return</span> <span class="num">0</span>;
}
<span class="cmt">/* Output:
Angka ke-1
Angka ke-2
Angka ke-3
Angka ke-4
Angka ke-5
*/</span></pre>
        </div>

        <div class="materi-analogi">
            <div class="materi-analogi-icon">STRUKTUR</div>
            <div class="materi-analogi-text">
                <strong>Struktur for:</strong> <code>for (mulai; sampai; langkah) { ... }</code><br>
                Contoh: <code>for (int i = 1; i <= 5; i++)</code><br>
                <ul>
                    <li><strong>mulai:</strong> <code>int i = 1</code> - mulai dari 1</li>
                    <li><strong>sampai:</strong> <code>i <= 5</code> - sampai i bernilai 5</li>
                    <li><strong>langkah:</strong> <code>i++</code> - tambah 1 setiap kali</li>
                </ul>
            </div>
        </div>

        <p><strong>Variasi for:</strong></p>
        <div class="materi-code-wrap">
            <pre class="materi-code"><span class="cmt">// Menghitung mundur dari 5 ke 1</span>
<span class="kw">for</span> (<span class="kw">int</span> i = <span class="num">5</span>; i >= <span class="num">1</span>; i--) {
    cout <span class="kw"><<</span> i <span class="kw"><<</span> <span class="str">" "</span>;
}
<span class="cmt">// Output: 5 4 3 2 1</span>

<span class="cmt">// Melompat dengan langkah 2</span>
<span class="kw">for</span> (<span class="kw">int</span> i = <span class="num">0</span>; i <= <span class="num">10</span>; i += <span class="num">2</span>) {
    cout <span class="kw"><<</span> i <span class="kw"><<</span> <span class="str">" "</span>;
}
<span class="cmt">// Output: 0 2 4 6 8 10</span></pre>
        </div>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Perulangan while</h2>
        <p>Pakai kalau <strong>belum tahu</strong> berapa kali harus diulang:</p>

        <div class="materi-code-wrap">
            <button class="materi-copy-btn" onclick="materiCopyCode(this)">Salin</button>
            <pre class="materi-code"><span class="kw">int</span> i = <span class="num">0</span>;
<span class="kw">while</span> (i < <span class="num">5</span>) {
    cout <span class="kw"><<</span> i <span class="kw"><<</span> <span class="str">" "</span>;
    i++;  <span class="cmt">// Jangan lupa tambah! Kalau enggak, loop terus</span>
}
<span class="cmt">// Output: 0 1 2 3 4</span></pre>
        </div>

        <div class="materi-tip">
            <div class="materi-tip-icon">PERHATIAN</div>
            <div class="materi-tip-content">
                <strong>Jangan lupa mengubah nilai kondisi!</strong><br>
                Kalau lupa <code>i++</code>, program akan <strong>berjalan terus (infinite loop)</strong> dan komputer bisa menjadi lemot.
            </div>
        </div>

        <p><strong>Contoh penggunaan while yang berguna:</strong></p>
        <div class="materi-code-wrap">
            <pre class="materi-code"><span class="cmt">// Validasi input: minta angka positif</span>
<span class="kw">int</span> angka;
cout <span class="kw"><<</span> <span class="str">"Masukkan angka positif: "</span>;
cin <span class="kw">>></span> angka;

<span class="kw">while</span> (angka <= <span class="num">0</span>) {
    cout <span class="kw"><<</span> <span class="str">"Harus positif! Masukkan lagi: "</span>;
    cin <span class="kw">>></span> angka;
}
cout <span class="kw"><<</span> <span class="str">"Angka yang dimasukkan: "</span> <span class="kw"><<</span> angka;</pre>
        </div>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Perulangan do...while</h2>
        <p>Menjalankan kode <strong>minimal sekali</strong>, baru cek kondisi:</p>

        <div class="materi-code-wrap">
            <button class="materi-copy-btn" onclick="materiCopyCode(this)">Salin</button>
            <pre class="materi-code"><span class="kw">int</span> i = <span class="num">0</span>;
<span class="kw">do</span> {
    cout <span class="kw"><<</span> i <span class="kw"><<</span> <span class="str">" "</span>;
    i++;
} <span class="kw">while</span> (i < <span class="num">5</span>);
<span class="cmt">// Output: 0 1 2 3 4</span>

<span class="cmt">// Contoh: Menu yang selalu muncul minimal sekali</span>
<span class="kw">int</span> pilihan;
<span class="kw">do</span> {
    cout <span class="kw"><<</span> <span class="str">"1. Mulai"</span> <span class="kw"><<</span> endl;
    cout <span class="kw"><<</span> <span class="str">"2. Keluar"</span> <span class="kw"><<</span> endl;
    cout <span class="kw"><<</span> <span class="str">"Pilih: "</span>;
    cin <span class="kw">>></span> pilihan;
} <span class="kw">while</span> (pilihan != <span class="num">2</span>);</pre>
        </div>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Menghentikan / Melewati Perulangan</h2>
        <table class="materi-table">
            <thead>
                <tr>
                    <th>Perintah</th>
                    <th>Fungsi</th>
                    <th>Contoh</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>break</code></td>
                    <td>Hentikan perulangan sepenuhnya</td>
                    <td>Keluar dari loop, lanjut ke kode setelah loop</td>
                </tr>
                <tr>
                    <td><code>continue</code></td>
                    <td>Lompat ke perulangan berikutnya</td>
                    <td>Lewati iterasi saat ini, lanjut ke iterasi berikutnya</td>
                </tr>
            </tbody>
        </table>

        <div class="materi-code-wrap">
            <button class="materi-copy-btn" onclick="materiCopyCode(this)">Salin</button>
            <pre class="materi-code"><span class="cmt">// break: berhenti di angka 5</span>
<span class="kw">for</span> (<span class="kw">int</span> i = <span class="num">1</span>; i <= <span class="num">10</span>; i++) {
    <span class="kw">if</span> (i == <span class="num">5</span>) <span class="kw">break</span>;
    cout <span class="kw"><<</span> i <span class="kw"><<</span> <span class="str">" "</span>;
}
<span class="cmt">// Output: 1 2 3 4</span>

<span class="cmt">// continue: lewati angka 3</span>
<span class="kw">for</span> (<span class="kw">int</span> i = <span class="num">1</span>; i <= <span class="num">5</span>; i++) {
    <span class="kw">if</span> (i == <span class="num">3</span>) <span class="kw">continue</span>;
    cout <span class="kw"><<</span> i <span class="kw"><<</span> <span class="str">" "</span>;
}
<span class="cmt">// Output: 1 2 4 5</span></pre>
        </div>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Loop di Dalam Loop (Nested Loop)</h2>
        <p>Berguna untuk membuat <strong>pola atau tabel</strong>:</p>

        <div class="materi-code-wrap">
            <button class="materi-copy-btn" onclick="materiCopyCode(this)">Salin</button>
            <pre class="materi-code"><span class="cmt">// Membuat segitiga angka</span>
<span class="kw">for</span> (<span class="kw">int</span> i = <span class="num">1</span>; i <= <span class="num">5</span>; i++) {
    <span class="kw">for</span> (<span class="kw">int</span> j = <span class="num">1</span>; j <= i; j++) {
        cout <span class="kw"><<</span> j <span class="kw"><<</span> <span class="str">" "</span>;
    }
    cout <span class="kw"><<</span> endl;  <span class="cmt">// Pindah baris</span>
}
<span class="cmt">/* Output:
1
1 2
1 2 3
1 2 3 4
1 2 3 4 5
*/</span>

<span class="cmt">// Tabel perkalian 1-5</span>
<span class="kw">for</span> (<span class="kw">int</span> i = <span class="num">1</span>; i <= <span class="num">5</span>; i++) {
    <span class="kw">for</span> (<span class="kw">int</span> j = <span class="num">1</span>; j <= <span class="num">5</span>; j++) {
        cout <span class="kw"><<</span> i <span class="kw"><<</span> <span class="str">"x"</span> <span class="kw"><<</span> j <span class="kw"><<</span> <span class="str">"="</span> <span class="kw"><<</span> i*j <span class="kw"><<</span> <span class="str">"\t"</span>;
    }
    cout <span class="kw"><<</span> endl;
}</pre>
        </div>
    </div>

    <div class="materi-card">
        <h2 class="materi-card-title">Perbandingan Ketiga Loop</h2>
        <table class="materi-table">
            <thead>
                <tr>
                    <th>Aspek</th>
                    <th>for</th>
                    <th>while</th>
                    <th>do-while</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Jumlah Eksekusi</td>
                    <td>Pasti (diketahui)</td>
                    <td>Bisa 0 kali</td>
                    <td>Minimal 1 kali</td>
                </tr>
                <tr>
                    <td>Kapan Pakai</td>
                    <td>Jumlah iterasi jelas</td>
                    <td>Kondisi iterasi tidak pasti</td>
                    <td>Harus dijalankan minimal sekali</td>
                </tr>
                <tr>
                    <td>Contoh</td>
                    <td>Menampilkan 1-10</td>
                    <td>Validasi input</td>
                    <td>Menu program</td>
                </tr>
                <tr>
                    <td>Struktur</td>
                    <td>for (init; cond; step)</td>
                    <td>while (cond)</td>
                    <td>do { } while (cond)</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="materi-tip">
        <div class="materi-tip-icon">TIP</div>
        <div class="materi-tip-content">
            <strong>Tips Memilih Loop:</strong><br>
            - <strong>for</strong>: kalau tahu berapa kali (contoh: array, range)<br>
            - <strong>while</strong>: kalau tergantung kondisi (contoh: validasi, baca file)<br>
            - <strong>do-while</strong>: kalau harus jalan minimal sekali (contoh: menu)<br>
            - Selalu pastikan ada <strong>exit condition</strong> agar tidak infinite loop
        </div>
    </div>

    <div class="materi-ringkasan">
        <h3>Ringkasan</h3>
        <ul>
            <li><strong>for</strong> = jumlah iterasi pasti</li>
            <li><strong>while</strong> = jumlah iterasi tidak pasti</li>
            <li><strong>do-while</strong> = minimal sekali</li>
            <li><strong>break</strong> = keluar dari loop</li>
            <li><strong>continue</strong> = lanjut ke iterasi berikutnya</li>
            <li><strong>Nested loop</strong> = loop di dalam loop</li>
        </ul>
    </div>

    <div class="materi-latihan">
        <h3>Pertanyaan untuk Latihan</h3>
        <ol>
            <li>Apa perbedaan antara for, while, dan do-while?</li>
            <li>Kapan kita menggunakan break dan kapan menggunakan continue?</li>
            <li>Buat program untuk menampilkan bilangan genap dari 2 sampai 20!</li>
            <li>Apa yang terjadi jika kita lupa mengubah kondisi di dalam while?</li>
            <li>Buat program untuk mencetak segitiga bintang (*) dengan nested loop!</li>
        </ol>
    </div>
</div>
HTML;
    }
}
