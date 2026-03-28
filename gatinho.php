<?php
$url = "https://api.thecatapi.com/v1/images/search?limit=10";
$response = file_get_contents($url);

$gatos = json_decode($response, true);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Galeria de Gatos</title>
    <style>
        body {
            background: #1e1e1e;
            font-family: Arial;
            color: white;
            text-align: center;
        }

        .galeria {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
        }

        img {
            width: 500px;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<h1> Galeria de Gatos</h1>

<div class="galeria">
    <?php foreach ($gatos as $gato): ?>
        <img src="<?= $gato["url"] ?>" alt="gato">
    <?php endforeach; ?>
</div>

</body>
</html>
