<?php
// ===================================================================
// PARTE 1: LÓGICA PHP (Processamento de Dados)
// ===================================================================

// Define o nome do arquivo que armazena os dados do estoque
$arquivo = 'estoque.json';

/**
 * Função para ler os dados do estoque a partir do arquivo JSON.
 * @return array Um array com os produtos do estoque.
 */
function lerDados() {
    global $arquivo;
    // Se o arquivo não existir, retorna um array vazio para começar do zero
    if (!file_exists($arquivo)) {
        return [];
    }
    // Lê o conteúdo do arquivo como uma string
    $json = file_get_contents($arquivo);
    // Decodifica a string JSON para um array associativo do PHP
    // O segundo parâmetro 'true' é essencial para obter um array
    return json_decode($json, true);
}

/**
 * Função para salvar os dados do estoque no arquivo JSON.
 * @param array $dados O array de produtos a ser salvo.
 */
function salvarDados($dados) {
    global $arquivo;
    // Codifica o array PHP para uma string JSON formatada (para fácil leitura humana)
    $json = json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    // Escreve/sobrescreve o arquivo com os novos dados
    file_put_contents($arquivo, $json);
}

// --- Ciclo Principal: Ler, Modificar, Escrever ---

// Verifica se a página foi acessada através de um envio de formulário (método POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. LER os dados que já existem no arquivo
    $produtos = lerDados();

    // 2. MODIFICAR os dados: criar um novo array para o produto com as informações do formulário
    $novoProduto = [
        'nome'       => $_POST['nome_produto'],
        'quantidade' => (int)$_POST['quantidade'], // Converte para número inteiro
        'preco'      => (float)$_POST['preco']      // Converte para número com casas decimais
    ];
    
    // Adiciona o novo produto ao final do array de produtos existentes
    $produtos[] = $novoProduto;

    // 3. ESCREVER os dados atualizados de volta no arquivo
    salvarDados($produtos);

    // Redireciona para a própria página para limpar o formulário e evitar reenvio
    // Este é um padrão importante chamado Post/Redirect/Get (PRG)
    header('Location: index.php');
    exit;
}

// Sempre lê os dados mais recentes do arquivo para exibir na tabela
$produtosParaExibir = lerDados();

// ===================================================================
// PARTE 2: HTML, CSS e Exibição dos Dados
// ===================================================================
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Estoque</title>
    <style>
        :root {
            --primary: #a259e6;
            --primary-light: #c084fc;
            --primary-dark: #6d28d9;
            --accent: #fbbf24;
            --bg: #f8f5fc;
            --white: #fff;
            --gray: #e5e7eb;
            --gray-dark: #6b7280;
            --gradient: linear-gradient(90deg, #a259e6 0%, #c084fc 100%);
            --gradient-dark: linear-gradient(90deg, #6d28d9 0%, #a259e6 100%);
        }
        html {
            box-sizing: border-box;
            font-size: 16px;
        }
        *, *:before, *:after {
            box-sizing: inherit;
        }
        body {
            font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: var(--bg);
            color: var(--primary-dark);
            min-height: 100vh;
        }
        .container {
            background: var(--white);
            max-width: 540px;
            margin: 40px auto 32px auto;
            border-radius: 18px;
            box-shadow: 0 6px 32px rgba(162,89,230,0.13);
            padding: 38px 28px 32px 28px;
            display: flex;
            flex-direction: column;
            gap: 18px;
            border: 2.5px solid #c084fc33;
        }
        h1 {
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            color: var(--primary);
            font-size: 2.2em;
            letter-spacing: 1px;
            margin: 0 0 18px 0;
            border: none;
            text-align: center;
            font-weight: 800;
        }
        h2 {
            color: var(--primary-dark);
            font-size: 1.25em;
            margin: 0 0 12px 0;
            border: none;
            text-align: left;
            font-weight: 700;
            background: var(--gradient-dark);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        form {
            background: var(--gradient);
            border-radius: 14px;
            padding: 22px 18px 14px 18px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            box-shadow: 0 2px 10px rgba(162,89,230,0.10);
        }
        form div {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        label {
            font-weight: 600;
            color: var(--primary-dark);
            font-size: 1em;
            letter-spacing: 0.5px;
        }
        input[type="text"], input[type="number"] {
            padding: 12px 10px;
            border: 1.5px solid #c084fc;
            border-radius: 7px;
            font-size: 1.08em;
            background: var(--white);
            color: var(--primary-dark);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        input[type="text"]:focus, input[type="number"]:focus {
            border-color: var(--primary);
            box-shadow: 0 2px 10px #c084fc55;
        }
        button {
            background: var(--gradient-dark);
            color: var(--white);
            border: none;
            border-radius: 7px;
            padding: 13px 0;
            font-size: 1.08em;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            margin-top: 8px;
            box-shadow: 0 2px 10px #c084fc33;
            transition: background 0.2s, transform 0.2s;
        }
        button:hover {
            background: var(--gradient);
            transform: translateY(-2px) scale(1.03);
        }
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: var(--white);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px #c084fc22;
            border: 1.5px solid #c084fc33;
        }
        th, td {
            padding: 14px 10px;
            text-align: left;
        }
        th {
            background: var(--gradient);
            color: var(--white);
            font-weight: 700;
            font-size: 1.05em;
            border-bottom: 2px solid #c084fc;
            letter-spacing: 0.5px;
        }
        td {
            color: var(--primary-dark);
            font-size: 1.04em;
        }
        tr:nth-child(even) td {
            background: #f3e8ff;
        }
        tr:nth-child(odd) td {
            background: var(--white);
        }
        .empty-message {
            text-align: center;
            color: var(--gray-dark);
            font-size: 1.08em;
            padding: 18px 0;
        }
        @media (max-width: 700px) {
            .container {
                max-width: 98vw;
                padding: 12vw 2vw 8vw 2vw;
            }
            table, th, td {
                font-size: 0.98em;
            }
        }
        @media (max-width: 480px) {
            .container {
                padding: 4vw 1vw 4vw 1vw;
            }
            h1 {
                font-size: 1.3em;
            }
            h2 {
                font-size: 1.05em;
            }
            th, td {
                padding: 8px 4px;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Sistema de Controle de Estoque</h1>

        <h2>Cadastrar Novo Produto</h2>
        <form action="index.php" method="post">
            <div>
                <label for="nome_produto">Nome do Produto:</label>
                <input type="text" id="nome_produto" name="nome_produto" required>
            </div>
            <div>
                <label for="quantidade">Quantidade:</label>
                <input type="number" id="quantidade" name="quantidade" min="0" required>
            </div>
            <div>
                <label for="preco">Preço (R$):</label>
                <input type="number" id="preco" name="preco" min="0" step="0.01" required placeholder="Ex: 19.99">
            </div>
            <button type="submit">Cadastrar Produto</button>
        </form>

        <h2>Estoque Atual</h2>
        <table>
            <thead>
                <tr>
                    <th>Nome do Produto</th>
                    <th>Quantidade</th>
                    <th>Preço Unitário</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($produtosParaExibir)): ?>
                    <tr>
                        <td colspan="3" class="empty-message">Nenhum produto cadastrado.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($produtosParaExibir as $produto): ?>
                        <tr>
                            <td><?= htmlspecialchars($produto['nome']) ?></td>
                            <td><?= $produto['quantidade'] ?></td>
                            <td>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>