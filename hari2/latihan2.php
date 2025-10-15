
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            margin: 0;
            padding: 0;
        }
        .col {
            background: #E0FFFF;
            cursor: pointer;
        }
        .col:hover {
            background: #ADD8E6;
        }
    </style>
</head>
<body>
    <div style="display: flex; justify-content: center; height: 100vh; align-items: center;">
        <div>
        <h4 style="text-align: center;">Table Perkalian</h4>
        <table style="border: solid #4e4e4eff">
        <?php
            for ($i=1; $i <= 10 ; $i++) { 
                echo "<tr>";
                for ($j=1; $j <= 10; $j++) { 
                    $r =$i*$j;
                    echo "<td style='padding: 20px 20px;' class='col'>$r</td>";
                }
                echo "</tr>";
                
            }
        ?>
        </table>
    </div>
    </div>
</body>
</html>