<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 2</title>
</head>
<body style="padding: 0; margin: 0;">
    <?php
        if (isset($_POST['submit'])) {
            $uts = $_POST["uts"];
            $uas = $_POST["uas"];
            $tugas = $_POST["tugas"];

            if ($uts == "" || $uas == "" || $tugas == "") {
                # code...
                echo "<div style='background-color: red; text-align: center; color: white;'>Nilai Tidak Boleh Kosong!</div>";
            } elseif ($uts < 0 || $uts > 100 || $uas < 0 || $uas > 100 || $tugas < 0 || $tugas > 100) {
                # code...
                echo "<div style='background-color: red; text-align: center; color: white;'>Nilai Harus Diantara 0 dan 100!</div>";

            }
            else {
                $nilaiAkhir = 40/100 * $uts + 40/100 * $uas + 20/100 * $tugas;
                $grade = null;
                switch ($nilaiAkhir) {
                    case $nilaiAkhir >= 85:
                        $grade = "A";
                        break;
                    case $nilaiAkhir >= 70:
                        $grade = "B";
                        break;
                    case $nilaiAkhir >= 60:
                        $grade = "C";
                        break;
                    case $nilaiAkhir >= 55:
                        $grade = "D";
                        break;
                    default:
                        $grade = "E";
                        break;
                }

                $graduation = null;
                switch ($grade) {
                    case $grade == "A" || $grade == "B" || $grade == "C":
                        # code...
                        $graduation = "LULUS";
                        break;
                    default:
                        # code...
                        break;
                        $graduation = "TIDAK LULUS";
                }
            }
        }
    ?>

    <div style="display: flex; justify-content: center; align-items: center; height: 100vh;">
        
    <form action="#" method="post"  >
         <div style="text-align: center;">
             <h4>Calculate Grade</h4>
         </div>
        <table style="background-color: gray; padding: 10px;">
            <tr>
                <td> <label for="uts">masukan nilai uts :</label></td>
                <td><input type="number" name="uts" id="uts" value="<?php echo $uts; ?>" ></td>
            </tr>
            <tr>
                <td> <label for="uas">masukan nilai uas :</label></td>
                <td> <input type="number" name="uas" value="<?php echo $uas; ?>" ></td>
            </tr>
            <tr>
                <td> <label for="tugas"> masukan nilai tugas :</label></td>
                <td><input type="number" name="tugas" value="<?php echo $tugas; ?>"></td>
            </tr>
        </table>
        <div style="text-align: center;">
            <button style="width: auto; margin-top: 10px; background: yellow; text-align: center;" name="submit">Calculate</button>
        </div>
        <div style="text-align: center; margin-top: 10px;">
            <?php
            if (isset($_POST['submit']) && isset($nilaiAkhir) && isset($grade)) {
                # code...
                echo "Your Point : $nilaiAkhir"; 
                echo "<br>";
                echo "Your Grade : $grade";
                echo "<br>";
                echo "$graduation";
            }
            ?>
        </div>
    </form>
    </div>



</body>
</html>