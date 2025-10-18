<?php
// Data mahasiswa (array asosiatif)
$mahasiswa = array(
    array("nama" => "Jeff Bezos", "nilai" => 8.5),
    array("nama" => "Jack Ma", "nilai" => 5.7),
    array("nama" => "Elon Musk", "nilai" => 6.0),
    array("nama" => "Zuckerberg", "nilai" => 9.2),
    array("nama" => "Bill Gates", "nilai" => 4.8),
);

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
    return $total / count($data);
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

// Hasil perhitungan
$totalNilai = hitungTotalNilai($mahasiswa);
$rataRata = hitungRataRata($mahasiswa);
$jumlahLulus = hitungLulus($mahasiswa);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Nilai Mahasiswa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3a0ca3;
            --success: #4cc9f0;
            --danger: #f72585;
            --warning: #f8961e;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --border-radius: 12px;
            --box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 30px 20px;
            color: var(--dark);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        header {
            text-align: center;
            margin-bottom: 40px;
            animation: fadeIn 1s ease;
        }

        h1 {
            color: var(--secondary);
            font-size: 2.5rem;
            margin-bottom: 10px;
            position: relative;
            display: inline-block;
        }

        h1:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--success);
            border-radius: 2px;
        }

        .subtitle {
            color: var(--gray);
            font-size: 1.1rem;
            margin-top: 20px;
        }

        .dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 25px;
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }

        .stat-card:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--primary);
        }

        .stat-card.success:before {
            background: var(--success);
        }

        .stat-card.warning:before {
            background: var(--warning);
        }

        .stat-card.danger:before {
            background: var(--danger);
        }

        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: var(--primary);
        }

        .stat-card.success .stat-icon {
            color: var(--success);
        }

        .stat-card.warning .stat-icon {
            color: var(--warning);
        }

        .stat-card.danger .stat-icon {
            color: var(--danger);
        }

        .stat-value {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-label {
            color: var(--gray);
            font-size: 1rem;
        }

        .table-container {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            margin-bottom: 40px;
            animation: slideUp 0.8s ease;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: var(--primary);
            color: white;
        }

        th {
            padding: 18px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 1rem;
        }

        th:first-child {
            border-top-left-radius: var(--border-radius);
        }

        th:last-child {
            border-top-right-radius: var(--border-radius);
        }

        tbody tr {
            transition: var(--transition);
        }

        tbody tr:hover {
            background: rgba(67, 97, 238, 0.05);
        }

        td {
            padding: 15px;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status.lulus {
            background: rgba(76, 201, 240, 0.2);
            color: var(--success);
        }

        .status.tidak-lulus {
            background: rgba(247, 37, 133, 0.2);
            color: var(--danger);
        }

        .progress-container {
            margin-top: 40px;
            background: white;
            border-radius: var(--border-radius);
            padding: 25px;
            box-shadow: var(--box-shadow);
        }

        .progress-title {
            font-size: 1.3rem;
            margin-bottom: 20px;
            color: var(--secondary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .progress-bar {
            height: 12px;
            background: #e9ecef;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 10px;
        }

        .progress-fill {
            height: 100%;
            border-radius: 10px;
            transition: width 1.5s ease-in-out;
            background: linear-gradient(90deg, var(--success), var(--primary));
        }

        .progress-labels {
            display: flex;
            justify-content: space-between;
            font-size: 0.9rem;
            color: var(--gray);
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            color: var(--gray);
            font-size: 0.9rem;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { 
                opacity: 0;
                transform: translateY(30px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .dashboard {
                grid-template-columns: 1fr;
            }
            
            th, td {
                padding: 12px 8px;
            }
            
            h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Data Nilai Mahasiswa</h1>
        </header>

        <div class="dashboard">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-value"><?= count($mahasiswa) ?></div>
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
                <div class="stat-value"><?= count($mahasiswa) - $jumlahLulus ?></div>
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
</body>
</html>