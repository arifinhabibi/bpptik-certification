<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div style="display: flex; justify-content: center; align-items: center; height: 100vh;">
    <form action="calculate.php" method="post"  >
        <table style="background-color: gray; padding: 10px;">
            <tr>
                <td> <label for="uts">masukan nilai uts :</label></td>
                <td><input type="number" name="uts" id="uts" min="0" max="100"></td>
            </tr>
            <tr>
                <td> <label for="uas">masukan nilai uas :</label></td>
                <td> <input type="number" name="uas" min="0" max="100"></td>
            </tr>
            <tr>
                <td> <label for="tugas"> masukan nilai tugas :</label></td>
                <td><input type="number" name="tugas" min="0"  max="100"></td>
            </tr>
            <tr>
                <td>
                    <button style="width: 100px; margin-top: 10px; background: yellow;">Nilai Akhir</button>
                </td>
            </tr>
        </table>
    </form>
    </div>

</body>
</html>