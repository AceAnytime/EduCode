<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan Materi {{ $tes->materi_urutan }}</title>
    <link rel="stylesheet" href="/css/learning.css">
    <style>
        .tes-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        .soal-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .soal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .soal-nomor {
            background: #4f46e5;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: bold;
        }

        .soal-pertanyaan {
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .soal-gambar {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 15px 0;
        }

        .opsi-jawaban {
            margin: 10px 0;
        }

        .opsi-jawaban label {
            display: block;
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .opsi-jawaban label:hover {
            background: #e3f2fd;
            border-color: #2196f3;
        }

        .opsi-jawaban input[type="radio"]:checked + label {
            background: #2196f3;
            color: white;
            border-color: #2196f3;
        }

        .jawaban-esai {
            width: 100%;
            min-height: 120px;
            padding: 12px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-family: inherit;
            font-size: 16px;
            resize: vertical;
        }

        .jawaban-esai:focus {
            outline: none;
            border-color: #2196f3;
        }

        .tombol-submit {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 25px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s ease;
            display: block;
            margin: 30px auto;
        }

        .tombol-submit:hover {
            transform: translateY(-2px);
        }

        .progress-bar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: #e9ecef;
            z-index: 1000;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
            transition: width 0.3s ease;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            animation: fadeIn 0.3s ease;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 0;
            border: 1px solid #888;
            width: 90%;
            max-width: 400px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            animation: slideIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .modal-header {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            padding: 20px;
            border-radius: 12px 12px 0 0;
            text-align: center;
        }

        .modal-body {
            padding: 20px;
            text-align: center;
        }

        .modal-footer {
            padding: 20px;
            text-align: center;
            border-top: 1px solid #eee;
        }

        .btn-modal {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin: 0 10px;
            transition: transform 0.2s ease;
        }

        .btn-modal:hover {
            transform: translateY(-2px);
        }

        .btn-cancel {
            background: #6c757d;
        }

        .btn-cancel:hover {
            background: #5a6268;
        }

        /* Modern Back Button */
        .floating-back {
            position: fixed;
            bottom: 30px;
            left: 30px;
            background: white;
            color: #667eea;
            padding: 12px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .floating-back:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .back-icon {
            font-size: 16px;
        }

        .back-text {
            font-size: 14px;
        }

        /* Modern Header Styles */
        .dashboard-header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            color: white;
        }

        .dashboard-header h1 {
            margin: 0;
            font-size: 2.5em;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .test-info {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        .test-info p {
            color: #666;
            font-size: 1.1em;
            margin: 0;
        }

        .test-info .highlight {
            color: #667eea;
            font-weight: 700;
        }
    </style>
</head>

<body>
    <div class="progress-bar">
        <div class="progress-fill" id="progressFill" style="width: 0%"></div>
    </div>

    <div class="container">
    <!-- Modern Header -->
    <div class="dashboard-header">
        <h1>🎯 Latihan Materi {{ $tes->materi_urutan }}</h1>
    </div>

    <!-- Back Button -->
    <div style="text-align: right; margin-bottom: 10px;">
        <a href="{{ route('siswa.latihan.index') }}" class="modern-back-button">
            <span class="back-icon">⬅</span>
            <span class="back-text">Kembali</span>
        </a>
    </div>

    <!-- Test Info -->
    <div class="test-info">
        <p>Latihan terdiri dari <span class="highlight">{{ $tes->soal->count() }}</span> soal</p>
    </div>

        <div class="tes-container">

            <form method="POST" action="{{ route('siswa.latihan.submit') }}" id="tesForm">
                @csrf
                <input type="hidden" name="tes_id" value="{{ $tes->id }}">

                @foreach($tes->soal as $index => $soal)
                <div class="soal-card" id="soal-{{ $soal->id }}">
                    <div class="soal-header">
                        <span class="soal-nomor">Soal {{ $index + 1 }}</span>
                        <span class="soal-tipe">{{ $soal->tipe === 'pg' ? 'Pilihan Ganda' : 'Esai' }}</span>
                    </div>

                    <div class="soal-pertanyaan">
                        {!! nl2br(e($soal->pertanyaan)) !!}
                    </div>

                    @if($soal->gambar)
                    <img src="{{ asset('storage/' . $soal->gambar) }}" alt="Gambar soal" class="soal-gambar">
                    @endif

                    @if($soal->tipe === 'pg')
                    <div class="opsi-jawaban">
                        @if($soal->opsi_a)
                        <input type="radio" name="jawaban[{{ $soal->id }}]" value="A" id="soal-{{ $soal->id }}-A" style="display: none;">
                        <label for="soal-{{ $soal->id }}-A">
                            <strong>A.</strong> {{ $soal->opsi_a }}
                        </label>
                        @endif

                        @if($soal->opsi_b)
                        <input type="radio" name="jawaban[{{ $soal->id }}]" value="B" id="soal-{{ $soal->id }}-B" style="display: none;">
                        <label for="soal-{{ $soal->id }}-B">
                            <strong>B.</strong> {{ $soal->opsi_b }}
                        </label>
                        @endif

                        @if($soal->opsi_c)
                        <input type="radio" name="jawaban[{{ $soal->id }}]" value="C" id="soal-{{ $soal->id }}-C" style="display: none;">
                        <label for="soal-{{ $soal->id }}-C">
                            <strong>C.</strong> {{ $soal->opsi_c }}
                        </label>
                        @endif

                        @if($soal->opsi_d)
                        <input type="radio" name="jawaban[{{ $soal->id }}]" value="D" id="soal-{{ $soal->id }}-D" style="display: none;">
                        <label for="soal-{{ $soal->id }}-D">
                            <strong>D.</strong> {{ $soal->opsi_d }}
                        </label>
                        @endif
                    </div>
                    @else
                    <textarea name="jawaban[{{ $soal->id }}]" class="jawaban-esai" placeholder="Tulis jawaban Anda di sini..." required></textarea>
                    @endif
                </div>
                @endforeach

                <button type="button" class="tombol-submit" onclick="showConfirmModal()">Kirim Jawaban</button>
            </form>
        </div>
    </div>



    <!-- Confirmation Modal -->
    <div id="confirmModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Konfirmasi Pengiriman</h2>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin mengirim jawaban? Pastikan semua jawaban sudah benar.</p>
            </div>
            <div class="modal-footer">
                <button class="btn-modal btn-cancel" onclick="closeModal()">Batal</button>
                <button class="btn-modal" onclick="submitForm()">Ya, Kirim</button>
            </div>
        </div>
    </div>

    <script>
        // Progress bar functionality
        const totalSoal = {{ $tes->soal->count() }};
        const progressFill = document.getElementById('progressFill');

        function updateProgress() {
            const answeredSoal = document.querySelectorAll('input[type="radio"]:checked, textarea:not(:placeholder-shown)').length;
            const progress = (answeredSoal / totalSoal) * 100;
            progressFill.style.width = progress + '%';
        }

        // Update progress on input change
        document.addEventListener('change', updateProgress);
        document.addEventListener('input', updateProgress);

        // Modal functions
        function showConfirmModal() {
            document.getElementById('confirmModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('confirmModal').style.display = 'none';
        }

        function submitForm() {
            closeModal();
            document.getElementById('tesForm').submit();
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('confirmModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>
