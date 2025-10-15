<?php
// Array bidimensional com alunos e suas notas (4 bimestres)
$alunos = [
    ["nome" => "Gabriela", "notas" => [7.5, 8.0, 6.5, 9.0]],
    ["nome" => "Lucas",    "notas" => [5.0, 4.5, 6.0, 5.5]],
    ["nome" => "Mariana",  "notas" => [9.0, 8.5, 9.5, 10.0]],
    ["nome" => "Rafael",   "notas" => [6.0, 5.5, 7.0, 6.5]],
    ["nome" => "Sofia",    "notas" => [4.0, 5.0, 4.5, 3.5]],
];

// Calcula média de cada aluno e adiciona no array
foreach ($alunos as $key => $aluno) {
    $media = array_sum($aluno["notas"]) / count($aluno["notas"]);
    $alunos[$key]["media"] = round($media, 1);
}

// Ordena os alunos pela média (decrescente)
usort($alunos, function($a, $b) {
    return $b["media"] <=> $a["media"];
});
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Notas 8º Ano A</title>
    <style>
        table {
            border-collapse: collapse;
            width: 70%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #000;
            padding: 10px;
            text-align: center;
        }
        th {
            background: #3498db;
            color: white;
        }
        .verde { color: green; font-weight: bold; }
        .vermelho { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">8º ANO A - Notas</h2>
    <table>
        <tr>
            <th>Nome</th>
            <th>1º Bim.</th>
            <th>2º Bim.</th>
            <th>3º Bim.</th>
            <th>4º Bim.</th>
            <th>Média</th>
        </tr>
        <?php 
        $somaTurma = 0;
        foreach ($alunos as $aluno): 
            $somaTurma += $aluno["media"];
            $classe = ($aluno["media"] >= 6) ? "verde" : "vermelho";
        ?>
        <tr>
            <td><?= $aluno["nome"] ?></td>
            <?php foreach ($aluno["notas"] as $nota): ?>
                <td><?= $nota ?></td>
            <?php endforeach; ?>
            <td class="<?= $classe ?>"><?= $aluno["media"] ?></td>
        </tr>
        <?php endforeach; ?>
        <!-- Linha final com média da turma -->
        <tr>
            <th colspan="5">Média da Turma</th>
            <th><?= round($somaTurma / count($alunos), 1) ?></th>
        </tr>
    </table>
</body>
</html>

<?php
/*
Comentário:
O foreach percorre todos os elementos do array $alunos.
Para cada aluno, ele acessa as notas, soma e calcula a média.
Também gera automaticamente as linhas da tabela no HTML.
Assim, evita repetições de código e facilita a exibição dinâmica.
*/
?>
