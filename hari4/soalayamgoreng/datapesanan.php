<?php 
    $dataPesanan = json_decode(file_get_contents('public/data.json', true), true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table, tr {
            border: 1px solid black;
        }
        table {
            border-spacing: 30px;
        }
       
    </style>
</head>
<body>
    <div style='display: flex; justify-content: center;'>
        <div>
        <h4>List Pesanan</h4>
        <table >
            <thead style='margin-right: 10px;'>
                <tr>
                    <td>Cabang</td>
                    <td>Jumlah Dada</td>
                    <td>Jumlah Paha</td>
                    <td>Jumlah Nasi</td>
                    <td>Speedy Fry</td>
                    <td>Total Harga</td>
                </tr>
            </thead>
            <?php foreach($dataPesanan as $pesanan) : ?>
                <tr>
                    <td ><?= $pesanan['cabang']; ?></td>
                    <td><?= number_format($pesanan['dada'], 0); ?></td>
                    <td><?= number_format($pesanan['paha'], 0); ?></td>
                    <td><?= number_format($pesanan['nasi'], 0); ?></td>
                    <td><?= $pesanan['speedfry'] ?  'ya' :  'tidak'; ?></td>
                    <td><?= number_format($pesanan['total'], 0); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
        </div>

    </div>

</body>
</html>