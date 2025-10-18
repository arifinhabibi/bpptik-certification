<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- Panggil library CSS di sini, sesuai INSTRUKSI KERJA #2 -->
	<link rel="stylesheet" href="public/bootstrap.css">

	<title>Memphis Fried Chicken</title>
</head>
<body>
    <?php
        //Definisikan array berisi lokasi cabang di sini, sesuai INSTRUKSI KERJA #3
		$dataCabang = [
			["key" => "ckg", "value" => "Cikarang"],
			["key" => "bks", "value" => "Bekasi"],
			["key" => "krwg", "value" => "Karawang"],
			["key" => "bgr", "value" => "Bogor"],
		];

        //Urutkan array yang telah didefinisikan di atas di sini, sesuai INSTRUKSI KERJA #4
		usort($dataCabang, fn($a, $b) => $a["value"] <=> $b["value"]);
		
    ?>

	<div class="container border my-5">
		<!-- Tampilkan logo MFC sesuai INSTRUKSI KERJA #1a -->
		<img src="public/logo_mfc.JPG" alt="logo">

		<h2>Form Pemesanan</h2>
		<br>
		<form action="index.php" method="post" id="formPerhitungan">
			<div class="row mb-2">
				<!-- Masukkan dropdown berisi pilihan cabang di sini, sesuai INSTRUKSI KERJA #1b dan #5 -->
				<label for="cbg" >Cabang :</label>
				<select name="cabang" id="cbg" class="form-control" required>
					<?php foreach ($dataCabang as $cabang) : ?>
						<option value="<?= $cabang["value"] ?>"><?= $cabang["value"] ?></option>
					<?php endforeach; ?>
				</select>

			</div>

			<div class="row mb-2">
				<!-- Masukkan teks untuk jumlah dada ayam di sini, sesuai INSTRUKSI KERJA #1c -->
				<label for="jmlhdada">Jumlah Dada Ayam :</label>
				<input type="number" min="0" max="100" name="dada" class="form-control" id="jmlhdada" required>
			</div>

			<div class="row mb-2">
				<!-- Masukkan teks untuk jumlah paha ayam di sini, sesuai INSTRUKSI KERJA #1c -->
				<label for="jmlhpaha">Jumlah Paha Ayam :</label>
				<input type="number" min="0" max="100" class="form-control" name="paha" class="form-control" id="jmlhpaha" required>

			</div>

			<div class="row mb-2">
				<!-- Masukkan teks untuk jumlah nasi di sini, sesuai INSTRUKSI KERJA #1c -->
				<label for="jmlhnasi">Jumlah Nasi :</label>
				<input type="number" min="0" max="100" class="form-control" class="form-control" name="nasi" class="form-control" id="jmlhnasi" required>

			</div>

			<div class="row mb-2 d-flex">
				<!-- Masukkan radio button untuk pilihan teknik menggoreng ayam di sini, sesuai INSTRUKSI KERJA #1d -->
				<label for="" class="mr-3">Teknik Goreng :</label>
				<div class="d-flex flex-column">
					<div>
						<input type="radio" name="speedfry" value="false" id="nrml" required>
						<label for="nrml">Normal</label>
					</div>
					<div>
						<input type="radio" name="speedfry" value="true" id="spd" required>
						<label for="spd">Speedy fry</label>
					</div>
				</div>

			</div>

			<div class="row">
                <!-- Masukkan tombol submit di sini, sesuai INSTRUKSI KERJA #1e -->
				<button type="submit" name="hitung" class="btn btn-primary">Hitung</button>

			</div>
		</form>
	</div>

	<?php

	if(isset($_POST['hitung'])) {

        //mengambil data pesanan dari form
		$dataPesanan = array(
            'cabang' => $_POST['cabang'],
			'dada' => $_POST['dada'],
			'paha' => $_POST['paha'],
			'nasi' => $_POST['nasi'],
			'speedfry' => $_POST['speedfry']
		);

        //Simpan jumlah masing-masing item yang dipesan dalam variabel-variabel yang telah ditentukan di sini, sesuai INSTRUKSI KERJA #6
		$jmlDada = $dataPesanan['dada'];
		$jmlPaha = $dataPesanan['paha'];
		$jmlNasi = $dataPesanan['nasi'];
		
		
        //Simpan cabang yang dipilih dalam variabel yang telah ditentukan di sini, sesuai INSTRUKSI KERJA #7
		$cabang = $dataPesanan['cabang'];
		
        
        //Simpan pilihan cara menggoreng dalam variabel yang telah ditentukan di sini, sesuai INSTRUKSI KERJA #8
		$speedFry = $dataPesanan['speedfry'];
		if ($speedFry == "true") {
			$speedFry = true;
		} else {
			$speedFry = false;
		}

        //Gunakan pencabangan untuk menentukan harga satuan per item di sini, sesuai INSTRUKSI KERJA #9
		$hrgDada = 0;
		$hrgPaha = 0;
		$hrgNasi = 0;
		switch ($cabang) {
			case 'Cikarang':
				if ($speedFry) {
					# code...
					$hrgDada = 12000 + 3000;
					$hrgPaha = 9000 + 3000;
				} else {
					$hrgDada = 12000;
					$hrgPaha = 9000;
				}
				$hrgNasi = 6000;
				break;
			default:
				if ($speedFry) {
					$hrgDada = 11000 + 3000;
					$hrgPaha = 8000 + 3000;
				} else {
					$hrgDada = 11000;
					$hrgPaha = 8000;
				}
				$hrgNasi = 5000;
				break;
		}


		// Implementasikan fungsi hitung_total_harga_item di sini, sesuai INSTRUKSI KERJA #10 
		function hitung_total_harga_item($hrgItem, $jmlhItem)
		// ini adalah suatu fungsi untuk menghitung total harga item
		// dengan parameter $hrgitem dan $jmlhItem 
		// serta akan mengembalikan nilai total harga item
		{
			return 	$hrgItem * $jmlhItem;
		}

		// Gunakan fungsi hitung_total_harga_item untuk menghitung total harga masing-masing item di sini, sesuai INSTRUKSI KERJA #11
		$totDada = hitung_total_harga_item($hrgDada, $jmlDada);
		$totPaha = hitung_total_harga_item($hrgPaha, $jmlPaha);
		$totNasi = hitung_total_harga_item($hrgNasi, $jmlNasi);

		// Hitung total harga semua item yang harus dibayar di sini, sesuai INSTRUKSI KERJA #12
		$totalHarga = $totDada + $totPaha + $totNasi;

		// Simpan data pemesanan ke dalam file JSON di sini, sesuai INSTRUKSI KERJA #13
		$berkas = "public/data.json";

		$dataPesanan = array(
            'cabang' => $cabang,
			'dada' => $totDada,
			'paha' => $totPaha,
			'nasi' => $totNasi,
			'speedfry' => $speedFry,
			'total' => $totalHarga
		);

		if (file_exists($berkas)) {
			$dataLama = json_decode(file_get_contents($berkas), true);

			if (!is_array($dataLama)) {
				$dataLama = [];
			}
		} else {
			$dataLama = [];
		}

		$dataLama[] = $dataPesanan;

		$dataJson = json_encode($dataLama, JSON_PRETTY_PRINT);

		file_put_contents($berkas, $dataJson);

		//	Menampilkan data pemesanan.
		//  KODE DI BAWAH INI TIDAK PERLU DIMODIFIKASI!!!
		echo "
		<br/>
		<div class='container'>
		<div class='row'>
		<!-- Menampilkan cabang. -->
		<div class='col-lg-5'>Cabang:</div>
		<div class='col-lg-5'>".$cabang." </div>
		</div>
		<div class='row'>
		<!-- Menampilkan apakah teknik speed fry digunakan. -->
		<div class='col-lg-5'>Menggunakan teknik speed fry:</div>
		<div class='col-lg-5'>".($speedFry ? 'Ya' : 'Tidak')."</div>
		</div>
        <br>
		<div class='row'>
		<!-- Menampilkan jumlah dada ayam yang dipesan. -->
		<div class='col-lg-5'>Jumlah Dada Ayam:</div>
		<div class='col-lg-5'>".$jmlDada."</div>
		</div>
		<div class='row'>
		<!-- Menampilkan harga dada ayam per satuan. -->
		<div class='col-lg-5'>Harga Satuan Dada Ayam:</div>
		<div class='col-lg-5'>Rp ".$hrgDada."</div>
		</div>
		<div class='row'>
		<!-- Menampilkan total harga dada ayam. -->
		<div class='col-lg-5'>Total Harga Dada Ayam:</div>
		<div class='col-lg-5'>Rp ".$totDada."</div>
		</div>
        <br>
		<div class='row'>
		<!-- Menampilkan jumlah paha ayam yang dipesan. -->
		<div class='col-lg-5'>Jumlah Paha Ayam:</div>
		<div class='col-lg-5'>".$jmlPaha."</div>
		</div>
		<div class='row'>
		<!-- Menampilkan harga paha ayam per satuan. -->
		<div class='col-lg-5'>Harga Satuan Paha Ayam:</div>
		<div class='col-lg-5'>Rp ".$hrgPaha."</div>
		</div>
		<div class='row'>
		<!-- Menampilkan total harga paha ayam. -->
		<div class='col-lg-5'>Total Harga Paha Ayam:</div>
		<div class='col-lg-5'>Rp ".$totPaha."</div>
		</div>
        <br>
		<!-- Menampilkan jumlah nasi yang dipesan. -->
		<div class='row'>
		<div class='col-lg-5'>Jumlah Nasi:</div>
		<div class='col-lg-5'>".$jmlNasi."</div>
		</div>
		<div class='row'>
		<!-- Menampilkan harga nasi per satuan. -->
		<div class='col-lg-5'>Harga Satuan Nasi:</div>
		<div class='col-lg-5'>Rp ".$hrgNasi."</div>
		</div>
		<div class='row'>
		<!-- Menampilkan total harga nasi. -->
		<div class='col-lg-5'>Total Harga Nasi:</div>
		<div class='col-lg-5'>Rp ".$totNasi."</div>
		</div>
        <br>
		<div class='row'>
		<!-- Menampilkan Total Keseluruhan. -->
		<div class='col-lg-5'>Total Harga Keseluruhan:</div>
		<div class='col-lg-5'>Rp ".$totalHarga." </div>
		</div>
		";
	}
	?>
	<a href="/certification-bpptik/hari4/soalayamgoreng/datapesanan.php" class="btn btn-primary mt-4 mb-5">Lihat Data Pesanan</a>
</body>
</html>