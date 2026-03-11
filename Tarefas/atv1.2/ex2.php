<?php

class Link
{
    public $linkImg;
    public $info;

    public function __construct($linkImg, $info)
    {
        $this->linkImg = $linkImg;
        $this->info = $info;
    }
}


function desenhaBotao($arrayObjetos, $tituloBotao)
{
    echo "<div class='dropdown'>";
    echo "<button class='dropbtn'>$tituloBotao</button>";
    echo "<div class='dropText'>";

    foreach ($arrayObjetos as $objeto) {
        echo "<span>";
        echo "<img src='" . $objeto->linkImg . "' width='20' height='20' alt='Imagem'>";
        echo $objeto->info;
        echo "</span>";
    }

    echo "</div>";
    echo "</div>";
}


$link1 = new Link("https://upload.wikimedia.org/wikipedia/commons/thumb/f/f5/Flamengo_braz_logo.svg/1200px-Flamengo_braz_logo.svg.png", "Flamengo");
$link2 = new Link("https://logodetimes.com/times/corinthians/logo-corinthians-4096x4096.png", "Corinthians");
$link3 = new Link("https://logodetimes.com/times/sao-paulo/logo-sao-paulo-4096x4096.png", "São Paulo");
$link4 = new Link("https://logodetimes.com/times/palmeiras/logo-palmeiras-4096x4096.png", "Palmeiras");
$link5 = new Link("https://logodetimes.com/times/santos/logo-santos-4096x4096.png", "Santos");
$link6 = new Link("https://logodetimes.com/times/gremio/logo-gremio-4096x4096.png", "Grêmio");
$link7 = new Link("https://logodetimes.com/times/internacional/logo-internacional-4096x4096.png", "Internacional");
$link8 = new Link("https://logodetimes.com/times/chapecoense/logo-chapecoense-4096x4096.png", "Chapecoense");
$link9 = new Link("https://logodetimes.com/times/atletico-mineiro/logo-atletico-mineiro-4096x4096.png", "Atlético-MG");
$link10 = new Link("https://logodetimes.com/times/cruzeiro/logo-cruzeiro-4096x4096.png", "Cruzeiro");
$link11 = new Link("https://logodetimes.com/times/botafogo/logo-botafogo-4096x4096.png", "Botafogo");
$link12 = new Link("https://logodetimes.com/times/vasco-da-gama/logo-vasco-da-gama-4096x4096.png", "Vasco");

$botao1 = [$link1, $link2, $link3];
$botao2 = [$link4, $link5, $link6];
$botao3 = [$link7, $link8, $link9];
$botao4 = [$link10, $link11, $link12];

$titulos = ["Times do Rio", "Times de SP", "Times do Sul", "Times de MG"];
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Botões com Imagens de Times</title>
    <link rel="stylesheet" href="estilo_botao.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f0f0f0;
        }

        h1 {
            width: 100%;
            text-align: center;
            color: #333;
        }
    </style>
</head>

<body>
    <h1>Times de Futebol Brasileiros</h1>

    <?php

    desenhaBotao($botao1, $titulos[0]);
    desenhaBotao($botao2, $titulos[1]);
    desenhaBotao($botao3, $titulos[2]);
    desenhaBotao($botao4, $titulos[3]);
    ?>
</body>

</html>