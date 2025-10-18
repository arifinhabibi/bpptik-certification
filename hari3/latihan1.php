<?php
    $students = [
        ["nama" => "Udin", "nilai" => 7],
        ["nama" => "Asep", "nilai" => 6]
    ];

    $JSONString = json_encode($students);

    echo $JSONString . "<br>";

    file_put_contents("resource/students.json", $JSONString);
    echo "Data disimpan di /resource";

?>