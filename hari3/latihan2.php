<?php
    $JSONstring = file_get_contents("resource/students.json", true);

    $JSONDecode = json_decode($JSONstring, true);

    var_dump($JSONDecode);
?>