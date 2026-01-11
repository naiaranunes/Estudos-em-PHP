<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Resultado do processamento</h1>
    </header>
    <main>
        <p>
        <?php
            //pegando o input
            $n = $_REQUEST["numero"] ?? 0;
            $a = $n -1;
            $s = $n + 1;
            echo "O número escolhido foi <strong>$n</strong>";
            echo "<br> O seu antecessor é <em>$a<em>";
            echo "<br>O seu sucessor é <em>$s<em>";
        ?>
        </p>
        <button onclick="history.go(-1)">&#x2b05;Voltar</button>
    </main>
</body>
</html>