<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $data = [90, 80, 40, 27, 83];

    echo array_reduce($data, function($a, $b) {
        return $a + $b;
    }, 0) / count($data);
?>y
</body>
</html>