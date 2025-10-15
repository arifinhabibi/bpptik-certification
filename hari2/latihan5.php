<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 5</title>
</head>
<body style="padding: 0; margin: 0;">
    <?php
        if (isset($_POST['submit'])) {
            $uts = $_POST["uts"];
            $uas = $_POST["uas"];
            $tugas = $_POST["tugas"];

            if ($uts == "" || $uas == "" || $tugas == "") {
                echo "<div style='background-color: red; text-align: center; color: white;'>Nilai Tidak Boleh Kosong!</div>";
            } elseif ($uts < 0 || $uts > 100 || $uas < 0 || $uas > 100 || $tugas < 0 || $tugas > 100) {
                echo "<div style='background-color: red; text-align: center; color: white;'>Nilai Harus Diantara 0 dan 100!</div>";
            }
            else {
                $point = TotalPoint($uts, $uas, $tugas);
                $grade = grading($point);
                $graduation = decisionGraduation($grade);
            }
        }

        function TotalPoint($uts, $uas, $tugas) {
            return 40/100 * $uts + 40/100 * $uas + 20/100 * $tugas;
        }

        function grading($nilaiAkhir) {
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
            return $grade;
        }

        function decisionGraduation($grade) {
            $graduation = null;
            switch ($grade) {
                case $grade == "A" || $grade == "B" || $grade == "C":
                    $graduation = "LULUS";
                    break;
                default:
                    break;
                    $graduation = "TIDAK LULUS";
            }

            return $graduation;
        }
    ?>

    <div style="display: flex; justify-content: center; align-items: center; height: 100vh;">
            <div style="background-color: #C0C0C0; padding: 40px 20px; border-radius: 20px;">
                <form action="#" method="post"  >
                    <div style="text-align: center;">
                        <h4>Graduate Calculation</h4>
                    </div>
                    <table >
                        <tr>
                            <td> <label for="uts">nilai uts :</label></td>
                            <td><input type="number" name="uts" id="uts" value="<?php echo $uts; ?>" placeholder="masukan nilai disini..." ></td>
                        </tr>
                        <tr>
                            <td> <label for="uas">nilai uas :</label></td>
                            <td> <input type="number" name="uas" value="<?php echo $uas; ?>"  placeholder="masukan nilai disini..."></td>
                        </tr>
                        <tr>
                            <td> <label for="tugas"> nilai tugas :</label></td>
                            <td><input type="number" name="tugas" value="<?php echo $tugas; ?>"  placeholder="masukan nilai disini..."></td>
                        </tr>
                    </table>
                    <div style="text-align: center;">
                        <button style="width: auto; margin-top: 10px; background: yellow; text-align: center; border: none; padding: 10px 15px; border-radius: 10px;" name="submit">Calculate</button>
                    </div>
                    <div style="text-align: center; margin-top: 10px;">
                        <?php
                            if (isset($_POST['submit']) && isset($point) && isset($grade)) {
                                echo "Your Point : $point"; 
                                echo "<br>";
                                echo "Your Grade : $grade";
                                echo "<br>";
                                echo "$graduation";
                            }
                        ?>
                    </div>
                </form>
            </div>

    </div>
</body>
</html>