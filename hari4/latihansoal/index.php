<?php
//Instruksi ke-1 Pembuatan Array
$layanan = [
    ["name" => "Same Day", "key" => "same-day"],
    ["name" => "Ekspress", "key" => "ekspres"],
    ["name" => "Reguler", "key" => "reguler"],
    ["name" => "Drone Delivery", "key" => "drone-delivery"],
    ["name" => "Instant", "key" => "instant"],
];
//.....

//Instruksi ke-2 Pengurutan Array
usort($layanan, fn($a, $b) => $a['name'] <=> $b['name']);



//.....

//Instruksi ke-6 Fungsi hitung_biaya_kirim beserta komentar untuk menjelaskan fungsi tersebut
function hitung_biaya_kirim($baseCost, $distance, $costPerKM) 
// ini adalah fungsi untuk menghitung biaya delivery
// dengan rumus biaya dasar + jarak + biaya per KM
// dan mengembalikan nilai biaya kirim
{
    return $baseCost + ($distance * $costPerKM);
}
//....


?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemesanan Kurir Online</title>
    <!-- Instruksi ke-4 Hubungkan CSS -->
    <link rel="stylesheet" href="bootstrap.css">
    <!-- ..... -->
</head>
<body>
<div class="container mt-5">
    <div class="header">
        <!-- Instruksi ke-5 Penambahan Logo -->
        <img src="logo.png" style="width: 100px;" alt="logo">
        <!-- .... -->
        <h1>Pemesanan Kurir Online</h1>
    </div>
    <form action="" method="POST">

        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan Nama Anda">
        </div>

        <div class="mb-3">
            <label for="no_hp" class="form-label">No Hp</label>
            <input type="text" class="form-control" id="no_hp" name="no_hp" placeholder="Masukkan No Hp">
        </div>

        <div class="mb-3">
            <label for="layanan" class="form-label">Jenis Layanan</label>
            <!-- Instruksi ke-3 Pilihan Jenis Layanan menggunakan Dropdown memanfaatkan perulangan array -->
            <select name="layanan" id="" class="form-control">
                <!-- <option value="reguler">reguler</option>
                <option value="ekspres">ekspres</option>
                <option value="same-day">same day</option>
                <option value="instant">instant</option>
                <option value="drone-delivery">drone delivery</option> -->
                <?php foreach ($layanan as $value): ?>
                    <option value="<?= $value["key"]; ?>"><?= $value["name"]; ?></option>
                <?php endforeach; ?>
            </select>
            <!-- ........ -->
        </div>

        <div class="mb-3">
            <label for="jarak" class="form-label">Jarak Pengiriman (km)</label>
            <input type="number" class="form-control" id="jarak" name="jarak" placeholder="Masukkan Jarak">
        </div>

        <button type="submit" class="btn btn-primary" name="hitung">Hitung</button>
    </form>


    <?php 
      if(isset($_POST['hitung'])){
        $nama = $_POST["nama"];
        $no_hp = $_POST["no_hp"];
        $jenis_layanan = $_POST["layanan"];
        $jarak_pengiriman = (int)$_POST["jarak"];

        $total_biaya = 0;
        $hasil = "";

        //Instruksi ke-7 kontrol percabangan untuk menentukan biaya platform dan biaya per km berdasarkan jenis layanan
        //Instruksi ke-8 Simpan biaya dasar dalam variabel $biaya_dasar dan biaya per km dalam $tarif_per_km
        $biaya_dasar = 0;
        $tarif_per_km = 0;
        switch ($jenis_layanan) {
            case 'reguler':
                $biaya_dasar = 8000;
                $tarif_per_km = 3000;
                break;
            
            case 'ekspres':
                $biaya_dasar = 10000;
                $tarif_per_km = 4000;
                break;
            case 'same-day':
                $biaya_dasar = 15000;
                $tarif_per_km = 5000;
                break;
            case 'instant':
                $biaya_dasar = 20000;
                $tarif_per_km = 7000;
                break;
            case 'drone-delivery':
                # code...
                $biaya_dasar = 30000;
                $tarif_per_km = 10000;
                break;
            default:
                break;
        }
        //.....
        

        // Hitung total biaya
        $total_biaya = hitung_biaya_kirim($biaya_dasar, $jarak_pengiriman, $tarif_per_km);

        // Simpan ke file JSON
        $data = [
            "nama" => $nama,
            "no_hp" => $no_hp,
            "layanan" => $jenis_layanan,
            "jarak" => $jarak_pengiriman,
            "total_biaya" => $total_biaya
        ];

        $file = 'data.json';
        //Instruksi ke-9 Simpan data pemesanan ke file data.json dalam format JSON
        $dataOld = json_decode(file_get_contents($file, true), true);
        file_put_contents($file, json_encode(array_push($dataOld, $data), JSON_PRETTY_PRINT));
        //.....

        echo "<div class='alert alert-success mt-4'>
        <h5>Pemesanan Berhasil:</h5>
        <strong>Nama:</strong> " . $nama . "<br>
        <strong>No Hp:</strong> " . $no_hp . "<br>
        <strong>Jenis Layanan:</strong> " . $jenis_layanan . "<br>
        <strong>Jarak:</strong> " . $jarak_pengiriman . " km <br>
        <strong>Total Biaya:</strong> Rp " . number_format($total_biaya, 0, ',', '.')."<br>
        </div>";
      }
    //Instruksi ke-13 Buatlah FILE README yang menjelaskan Deskripsi Aplikasi, Tujuan aplikasi, Cara penggunaan, Struktur folder
    $readme = <<<EOT
    ## APP DELIVERY
    Aplikasi Pemesanan Kurir Online sederhana berbasis web.
    ## Tujuan
    membantu masyarakat untuk menemukan kurir.
    ## Cara Penggunaan
    - Start
    - Isi Form
    - Submit
    - Proses
    ## Structure Folder
    |-index.php
    |-bootstrap.css
    |-logo.png
    |-README.md

    EOT;
    file_put_contents('README.md', $readme);
  
    ?>
</div>
</body>
</html>
