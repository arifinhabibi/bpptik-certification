<?php
// Data mahasiswa (array asosiatif)
$mahasiswa = json_decode(file_get_contents('resource/students.json', true), true);

// Fungsi hitung total nilai
function hitungTotalNilai($data) {
    $total = 0;
    foreach ($data as $mhs) {
        $total += $mhs["nilai"];
    }
    return $total;
}

// Fungsi hitung rata-rata nilai
function hitungRataRata($data) {
    $total = hitungTotalNilai($data);
    return count($data) > 0 ? $total / count($data) : 0;
}

// Fungsi hitung jumlah peserta yang lulus (nilai >= 6)
function hitungLulus($data) {
    $lulus = 0;
    foreach ($data as $mhs) {
        if ($mhs["nilai"] >= 6) {
            $lulus++;
        }
    }
    return $lulus;
}

// Proses form tambah data
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $nilai = floatval($_POST['nilai']);
    
    // Validasi input
    if (!empty($nama) && $nilai >= 0 && $nilai <= 10) {
        // Tambah data baru ke array menggunakan array_push()
        array_push($mahasiswa, array("nama" => $nama, "nilai" => $nilai));
        
        // Simpan kembali ke file JSON (opsional)
        file_put_contents('resource/students.json', json_encode($mahasiswa, JSON_PRETTY_PRINT));
    }
}

// Hasil perhitungan
$totalMahasiswa = count($mahasiswa);
$totalNilai = hitungTotalNilai($mahasiswa);
$rataRata = hitungRataRata($mahasiswa);
$jumlahLulus = hitungLulus($mahasiswa);
$tidakLulus = $totalMahasiswa - $jumlahLulus;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Nilai Mahasiswa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="resource/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Data Nilai Mahasiswa</h1>
            <button class="btn-tambah" onclick="bukaPopup()">
                <i class="fas fa-plus"></i>
                Tambah Data Mahasiswa
            </button>
        </header>

        <div class="dashboard">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-value"><?= $totalMahasiswa ?></div>
                <div class="stat-label">Total Mahasiswa</div>
            </div>

            <div class="stat-card success">
                <div class="stat-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="stat-value"><?= $jumlahLulus ?></div>
                <div class="stat-label">Mahasiswa Lulus</div>
            </div>

            <div class="stat-card warning">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-value"><?= number_format($rataRata, 2) ?></div>
                <div class="stat-label">Rata-rata Nilai</div>
            </div>

            <div class="stat-card danger">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="stat-value"><?= $tidakLulus ?></div>
                <div class="stat-label">Tidak Lulus</div>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Mahasiswa</th>
                        <th>Nilai</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mahasiswa as $index => $mhs): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($mhs["nama"]) ?></td>
                            <td><?= number_format($mhs["nilai"], 1) ?></td>
                            <td>
                                <span class="status <?= $mhs["nilai"] >= 6 ? 'lulus' : 'tidak-lulus' ?>">
                                    <?= $mhs["nilai"] >= 6 ? 'Lulus' : 'Tidak Lulus' ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal/Popup Form -->
    <div class="modal" id="modalTambah">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Tambah Data Mahasiswa</h2>
                <button class="close-btn" onclick="tutupPopup()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="formMahasiswa" method="POST" action="">
                    <div class="form-group">
                        <label for="nama">Nama Mahasiswa</label>
                        <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan nama mahasiswa" required>
                    </div>
                    <div class="form-group">
                        <label for="nilai">Nilai</label>
                        <input type="number" id="nilai" name="nilai" class="form-control" min="0" max="10" step="0.1" placeholder="Masukkan nilai (0-10)" required>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="tutupPopup()">Batal</button>
                        <button type="submit" class="btn btn-primary" name="submit">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Fungsi untuk membuka popup
        function bukaPopup() {
            document.getElementById('modalTambah').style.display = 'flex';
            document.getElementById('nama').focus();
        }

        // Fungsi untuk menutup popup
        function tutupPopup() {
            document.getElementById('modalTambah').style.display = 'none';
            document.getElementById('formMahasiswa').reset();
        }

        // Event listener untuk menutup modal saat klik di luar
        window.addEventListener('click', function(e) {
            if (e.target === document.getElementById('modalTambah')) {
                tutupPopup();
            }
        });
    </script>
</body>
</html>