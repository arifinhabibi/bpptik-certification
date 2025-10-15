<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan 2</title>
</head>
<body>


    <?php
        if (isset($_POST['submit'])) {
            $uts = $_POST["uts"];
            $uas = $_POST["uas"];
            $tugas = $_POST["tugas"];

            $nilaiAkhir = 40/100 * $uts + 40/100 * $uas + 20/100 * $tugas;
            
            $grade = null;
            switch ($nilaiAkhir) {
                case $nilaiAkhir >= 85:
                    # code...
                    $grade = "A";
                    break;
                case $nilaiAkhir >= 70:
                    # code...
                    $grade = "B";
                    break;
                case $nilaiAkhir >= 60:
                    # code...
                    $grade = "C";
                    break;
                case $nilaiAkhir >= 55:
                    # code...
                    $grade = "D";
                    break;
                default:
                    $grade = "E";
                    break;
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
                <td><input type="number" name="uts" id="uts" min="0" max="100" required></td>
            </tr>
            <tr>
                <td> <label for="uas">masukan nilai uas :</label></td>
                <td> <input type="number" name="uas" min="0" max="100" required></td>
            </tr>
            <tr>
                <td> <label for="tugas"> masukan nilai tugas :</label></td>
                <td><input type="number" name="tugas" min="0"  max="100" required></td>
            </tr>
        </table>
        <div style="text-align: center;">
            <button style="width: auto; margin-top: 10px; background: yellow; text-align: center;" name="submit">Calculate</button>
        </div>
        <div style="text-align: center; margin-top: 10px;">
            <?php
            if (isset($_POST['submit'])) {
                # code...
                echo "Your Point : $nilaiAkhir"; 
                echo "<br>";
                echo "Your Grade : $grade";
            }
            ?>
        </div>
    </form>
    </div>



</body>
</html>