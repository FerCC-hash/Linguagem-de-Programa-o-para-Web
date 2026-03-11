<?php
function gerarLinhaTabela($numero, $nome, $corFundo)
{

    if ($corFundo == 'amarelo') {
        $cor = '#ffff00';
    } elseif ($corFundo == 'verde') {
        $cor = '#00ff00';
    } else {
        $cor = '#ffffff';
    }


    return "<tr style='background-color: $cor;'>
                <td>$numero</td>
                <td>$nome</td>
            </tr>";
}


$jogadores = [
    ['numero' => 1, 'nome' => 'Tafarel', 'cor' => 'amarelo'],
    ['numero' => 2, 'nome' => 'Jorginho', 'cor' => 'verde'],
    ['numero' => 13, 'nome' => 'Aldair', 'cor' => 'amarelo'],
    ['numero' => 15, 'nome' => 'Márcio Santos', 'cor' => 'verde'],
    ['numero' => 6, 'nome' => 'Branco', 'cor' => 'amarelo'],
    ['numero' => 5, 'nome' => 'Mauro Silva', 'cor' => 'verde'],
    ['numero' => 8, 'nome' => 'Dunga', 'cor' => 'amarelo'],
    ['numero' => 17, 'nome' => 'Mazinho', 'cor' => 'verde'],
    ['numero' => 9, 'nome' => 'Zinho', 'cor' => 'amarelo'],
    ['numero' => 11, 'nome' => 'Romário', 'cor' => 'verde'],
    ['numero' => 7, 'nome' => 'Bebeto', 'cor' => 'amarelo']
];
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Seleção Brasileira 1994</title>
    <style>
        table {
            border-collapse: collapse;
            width: 50%;
            margin: 20px auto;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #cccccc;
        }
    </style>
</head>

<body>
    <h1 style="text-align: center;">Seleção Brasileira Campeã Mundial de 1994</h1>

    <table>
        <thead>
            <tr>
                <th>Número</th>
                <th>Nome</th>
            </tr>
        </thead>
        <tbody>
            <?php

            foreach ($jogadores as $jogador) {
                echo gerarLinhaTabela($jogador['numero'], $jogador['nome'], $jogador['cor']);
            }
            ?>
        </tbody>
    </table>
</body>

</html>