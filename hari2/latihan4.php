<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body style="background: #B0E0E6;">
    <div style="display: flex; justify-content: center; align-items: center;height: 100vh;">
        <div style="background: #F5FFFA; padding: 10px 20px; border-radius: 10px;">
            <h3 style="text-align: center;">Luas Trapesium</h3>
            <form action="#" method="post">
                <table>
                    <tr>
                        <td>sisi pertama</td>
                        <td><input type="number" name="sisiA"></td>
                    </tr>
                    <tr>
                        <td>sisi kedua</td>
                        <td><input type="number" name="sisiB"></td>
                    </tr>
                    <tr>
                        <td>tinggi</td>
                        <td><input type="number" name="tinggi"></td>
                    </tr>
                </table>
                <button style="display: flex; justify-content: center; width: 100%;margin-top: 10px;" name="submit">Hitung</button>
            </form>

            
            <h2 style="text-align: center;">
                Hasil:
            <?php
                if (isset($_POST["submit"])) {
                    $inputSisiA = $_POST['sisiA'];
                    $inputSisiB = $_POST['sisiB'];
                    $inputTinggi = $_POST['tinggi'];


                    function trapesium($sisiA, $sisiB, $tinggi) {
                        return (($sisiA + $sisiB) * $tinggi) / 2;
                    }


                    echo trapesium($inputSisiA, $inputSisiB, $inputTinggi);

                }

                ?>
            </h2>
        </div>

    </div>

</body>
</html>