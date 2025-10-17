<?php 
    $arquivo_dados = 'registro.txt'; // Definindo o arquivo como string, não fopen aqui
    $mensagem_status = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['salvar_registro'])) {
            $nome_usuario = filter_input(INPUT_POST, 'nome_usuario', FILTER_SANITIZE_SPECIAL_CHARS);
            $nota = filter_input(INPUT_POST, 'nota', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            $data_coletada = filter_input(INPUT_POST, 'data_coletada', FILTER_SANITIZE_SPECIAL_CHARS);
            $data_envio = date('Y-m-d H:i:s');

            if ($nome_usuario && $nota && $data_coletada) {
                $linha = "$data_envio | $data_coletada | $nome_usuario | $nota" . PHP_EOL;

                $arquivo = fopen($arquivo_dados, 'a');
                if ($arquivo) {
                    if (fwrite($arquivo, $linha) !== false) {
                        $mensagem_status = "✅ Registro salvo com sucesso!";
                    } else {
                        $mensagem_status = "❌ Erro ao escrever no arquivo.";
                    }
                    fclose($arquivo);
                } else {
                    $mensagem_status = "❌ Erro ao abrir o arquivo.";
                }
            } else {
                $mensagem_status = "⚠️ Todos os campos são obrigatórios.";
            }
        }
    }

    function mostrar_dados($arquivo_dados) {
        if (file_exists($arquivo_dados)) {
            $linhas = file($arquivo_dados, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            if (count($linhas) > 0) {
                echo "<h2>Registros Salvos</h2>";
                echo "<table border='1' cellpadding='5' cellspacing='0'>";
                echo "<tr><th>Data de Envio</th><th>Data da Coleta</th><th>Usuário</th><th>Nota</th></tr>";
                foreach ($linhas as $linha) {
                    $dados = explode(' | ', $linha);
                    echo "<tr>";
                    foreach ($dados as $dado) {
                        echo "<td>" . htmlspecialchars($dado) . "</td>";
                    }
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p>Nenhum registro encontrado.</p>";
            }
        } else {
            echo "<p>Arquivo de registros não encontrado.</p>";
        }
    }
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <title>Formulário de Registro</title>
</head>
<body>

    <?php if ($mensagem_status): ?>
        <p><?= $mensagem_status ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="nome_usuario">Nome do Usuário:</label><br>
        <input type="text" id="nome_usuario" name="nome_usuario" required><br><br>

        <label for="nota">Nota:</label><br>
        <input type="number" step="0.01" id="nota" name="nota" required><br><br>

        <label for="data_coletada">Data da Coleta:</label><br>
        <input type="date" id="data_coletada" name="data_coletada" required><br><br>

        <button type="submit" name="salvar_registro">Salvar Registro</button>
    </form>

    <hr>

    <?php mostrar_dados($arquivo_dados); ?>

</body>
</html>
