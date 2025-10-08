<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array didalam Array</title>
</head>
<body>
    <?php
    $kismi = array(
        "id" =>"kismi",
        "nama"=>" kismiati wulandari",
        "age" => 21,
        "homebase" => [
            "prodi" => "Sistem informasi",
            "fakultas" => "FTI"
        ]
     );
     var_dump($kismi); 
    ?>
</body>
</html>