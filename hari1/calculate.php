<?php
    $uts = $_POST["uts"];
    $uas = $_POST["uas"];
    $tugas = $_POST["tugas"];

    $nilaiAkhir = 40/100 * $uts + 40/100 * $uas + 20/100 * $tugas;

    echo "Nilai Akhir: $nilaiAkhir";

?>