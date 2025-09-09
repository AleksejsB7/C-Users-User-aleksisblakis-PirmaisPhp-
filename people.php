<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php

    $list = [
        ["name" => "aleksis", "email" => "Aleksisb@gmail.com", "language" => "php, java, html"],
        ["name" => "emils", "email" => "emils@gmail.com", "language" => "java"],
        ["name" => "harijs", "email" => "harijs@gmail.com", "language" => "html"]
    ];


    foreach ($list as $value) {
        echo "Name: " . $value["name"] . "<br>";
        echo "Email: " . $value["email"] . "<br>";
        echo "Languages: " . $value["language"] . "<br><br>";
    }
    ?>
</body>

</html>-