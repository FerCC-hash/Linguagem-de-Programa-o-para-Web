<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once("util/Conexao.php");
require_once("model/Filme.php");
require_once("dao/FilmeDAO.php");

$conexao = Conexao::getConexao();
$filmeDAO = new FilmeDAO($conexao);

$filme = new Filme();
$msgERRO = "";

if(isset($_POST['titulo'])) {
    $filme = new Filme(
        null,
        $_POST['titulo'] ?? null,
        $_POST['genero'] ?? null,
        $_POST['classificacao'] ?? null,
        $_POST['diretor'] ?? null,
        isset($_POST['lancamento']) && is_numeric($_POST['lancamento']) ? (int)$_POST['lancamento'] : null,
        isset($_POST['duracao']) && is_numeric($_POST['duracao']) ? (int)$_POST['duracao'] : null,
        $_POST['capa'] ?? null
    );
    
    if($filme->validar(true, $conexao)) {
        if($filmeDAO->inserir($filme)) {
            header("location: filmes.php");
            exit();
        } else {
            $msgERRO = "Erro ao salvar o filme no banco de dados!";
        }
    } else {
        $msgERRO = implode("<br>", $filme->getErros());
    }
}

$filmes = $filmeDAO->listarTodos();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogo de Filmes</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container { max-width: 1400px; margin: 0 auto; }
        
        h1 {
            text-align: center;
            color: white;
            margin-bottom: 30px;
            font-size: 2.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        h3 {
            color: #333;
            margin-bottom: 15px;
            border-bottom: 3px solid #667eea;
            display: inline-block;
            padding-bottom: 5px;
        }
        
        .cards-section, .table-section, .form-section {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 20px;
        }
        
        .card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .card:hover { transform: translateY(-5px); }
        
        .card-image {
            height: 350px;
            background-size: cover;
            background-position: center;
            background-color: #f0f0f0;
        }
        
        .card-content { padding: 15px; }
        .card-title { font-size: 1.2rem; font-weight: bold; color: #333; margin-bottom: 8px; }
        .card-info { color: #666; font-size: 0.9rem; margin-bottom: 5px; }
        
        .card-genre, .classification {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            margin-top: 8px;
        }
        
        .genre-D { background: #ff6b6b; color: white; }
        .genre-F { background: #4ecdc4; color: white; }
        .genre-R { background: #ff9f43; color: white; }
        .genre-A { background: #e74c3c; color: white; }
        .genre-C { background: #27ae60; color: white; }
        .classification { background: #95a5a6; color: white; margin-left: 5px; }
        
        .delete-btn-card {
            display: inline-block;
            margin-top: 10px;
            color: #e74c3c;
            text-decoration: none;
            font-size: 0.85rem;
        }
        
        .table-section { overflow-x: auto; }
        
        table { width: 100%; border-collapse: collapse; }
        
        th {
            background: linear-gradient(135deg, #000000 0%, #764ba2 100%);
            color: white;
            padding: 12px;
            text-align: left;
        }
        
        td { padding: 10px; border-bottom: 1px solid #ddd; }
        tr:hover { background: #f5f5f5; }
        
        .form-group { margin-bottom: 15px; }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        
        input, select {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
        }
        
        input:focus, select:focus { outline: none; border-color: #667eea; }
        
        button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
        }
        
        button:hover { transform: scale(1.02); }
        
        .error-message {
            background: #fee;
            color: #e74c3c;
            padding: 10px;
            border-radius: 8px;
            margin-top: 15px;
            border-left: 4px solid #e74c3c;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        @media (max-width: 768px) { .form-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="container">
        <h1>Catalogo de Filmes</h1>
        
        <div class="cards-section">
            <h3>Filmes em Destaque</h3>
            <div class="cards-container">
                <?php foreach($filmes as $f): ?>
                <div class="card">
                    <div class="card-image" style="background-image: url('<?= htmlspecialchars($f->getCapa() ?: 'https://via.placeholder.com/300x350?text=Sem+Capa') ?>');"></div>
                    <div class="card-content">
                        <div class="card-title"><?= htmlspecialchars($f->getTitulo()) ?></div>
                        <div class="card-info">Diretor: <?= htmlspecialchars($f->getDiretor()) ?></div>
                        <div class="card-info">Ano: <?= $f->getLancamento() ?></div>
                        <div class="card-info">Duracao: <?= $f->getDuracao() ?> min</div>
                        <div>
                            <span class="card-genre genre-<?= $f->getGenero() ?>"><?= $f->getNomeGenero() ?></span>
                            <span class="classification"><?= $f->getNomeClassificacao() ?></span>
                        </div>
                        <br>
                        <a href="filmes_excluir.php?id=<?= $f->getId() ?>" class="delete-btn-card" onclick="if(! confirm('Confirma a exclusao do filme?')) return false;">Excluir</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="table-section">
            <h3>Listagem Completa</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th><th>Titulo</th><th>Genero</th><th>Classificacao</th><th>Diretor</th><th>Lancamento</th><th>Duracao</th><th>Acoes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($filmes as $f): ?>
                    <tr>
                        <td><?= $f->getId() ?></td>
                        <td><?= htmlspecialchars($f->getTitulo()) ?></td>
                        <td><?= $f->getNomeGenero() ?></td>
                        <td><?= $f->getNomeClassificacao() ?></td>
                        <td><?= htmlspecialchars($f->getDiretor()) ?></td>
                        <td><?= $f->getLancamento() ?></td>
                        <td><?= $f->getDuracao() ?> min</td>
                        <td><a href="filmes_excluir.php?id=<?= $f->getId() ?>" onclick="if(! confirm('Confirma a exclusão?')) return false;" style="color: #e74c3c; text-decoration: none;">Excluir</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="form-section">
            <h3>Cadastrar Novo Filme</h3>
            <form action="" method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="titulo">Titulo do Filme *</label>
                        <input type="text" id="titulo" name="titulo" placeholder="Ex: O Poderoso Chefão" value="<?= htmlspecialchars($filme->getTitulo() ?? '') ?>" minlength="3" maxlength="100" required>
                    </div>
                    <div class="form-group">
                        <label for="diretor">Diretor *</label>
                        <input type="text" id="diretor" name="diretor" placeholder="Ex: Francis Ford Coppola" value="<?= htmlspecialchars($filme->getDiretor() ?? '') ?>" minlength="3" maxlength="70" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="genero">Genero * </label>
                        <select name="genero" id="genero" required>
                            <option value="">--- Selecione o genero ---</option>
                            <?php foreach(Filme::getGeneros() as $chave => $nome): ?>
                            <option value="<?= $chave ?>" <?= ($filme->getGenero() == $chave) ? "selected" : "" ?>><?= $nome ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="classificacao">Classificação Indicativa *</label>
                        <select name="classificacao" id="classificacao" required>
                            <option value="">--- Selecione a classificação ---</option>
                            <?php foreach(Filme::getClassificacoes() as $chave => $nome): ?>
                            <option value="<?= $chave ?>" <?= ($filme->getClassificacao() == $chave) ? "selected" : "" ?>><?= $nome ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="lancamento">Ano de Lancamento *</label>
                        <input type="number" id="lancamento" name="lancamento" placeholder="Ex: 1994" value="<?= $filme->getLancamento() ?? '' ?>" min="1888" max="2026" required>
                    </div>
                    <div class="form-group">
                        <label for="duração">Duração (minutos) *</label>
                        <input type="number" id="duracao" name="duracao" placeholder="Ex: 142" value="<?= $filme->getDuracao() ?? '' ?>" min="1" max="600" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="capa">URL da Capa (opcional - pode pegar qualquer imagem da internet)</label>
                    <input type="url" id="capa" name="capa" placeholder="https://exemplo.com/capa.jpg" value="<?= htmlspecialchars($filme->getCapa() ?? '') ?>">
                    <small style="color: #666; display: block; margin-top: 5px;">Dica: Use URLs de imagens da internet. Exemplo: https://m.media-amazon.com/images/I/71v5FcFjQAL._AC_UF894,1000_QL80_.jpg</small>
                </div>
                
                <button type="submit">Gravar Filme</button>
            </form>
            
            <?php if($msgERRO): ?>
            <div class="error-message"><strong>Erros encontrados:</strong><br><?= $msgERRO ?></div>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="validacao_filmes.js"></script>
</body>
</html>