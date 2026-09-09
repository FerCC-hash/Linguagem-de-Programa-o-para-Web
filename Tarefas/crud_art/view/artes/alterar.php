<?php

require_once(__DIR__ . "/../../model/Arte.php");
require_once(__DIR__ . "/../../controller/ArteController.php");

$msgErro = "";
$arte = NULL;

$arteCont = new ArteController();

//Verificação se o usuário já clicou no gravar
if(isset($_POST['nao_sei_informacoes'])) {
    //Atualizar os dados da obra no banco de dados

    //1- Capturar os dados preenchidos no formulário
    $id = $_POST["id"];
    $titulo = trim($_POST['titulo']) ? trim($_POST['titulo']) : NULL;
    $tipoArte = trim($_POST['tipo_arte']) ? trim($_POST['tipo_arte']) : NULL;
    $nomeAutor = trim($_POST['nome_autor']) ? trim($_POST['nome_autor']) : NULL;
    $dataPublicacao = trim($_POST['data_publicacao']) ? trim($_POST['data_publicacao']) : NULL;
    $periodoHistorico = trim($_POST['periodo_historico']) ? trim($_POST['periodo_historico']) : NULL;
    $linkImagem = trim($_POST['link_imagem']) ? trim($_POST['link_imagem']) : NULL;
    $descricao = trim($_POST['descricao']) ? trim($_POST['descricao']) : NULL;
    $naoSei = $_POST['nao_sei_informacoes'] == 'S' ? 'S' : 'N';

    //2- Criar um objeto Arte para persistí-lo
    $arte = new Arte();
    $arte->setId($id);
    $arte->setTitulo($titulo);
    $arte->setTipoArte($tipoArte);
    $arte->setNomeAutor($nomeAutor);
    $arte->setDataPublicacao($dataPublicacao);
    $arte->setPeriodoHistorico($periodoHistorico);
    $arte->setLinkImagem($linkImagem);
    $arte->setDescricao($descricao);
    $arte->setNaoSeiInformacoes($naoSei);

    //3- Validar os dados e salvar no banco
    $erros = $arteCont->alterar($arte);

    if(empty($erros)) 
        header("location: listar.php");
    else
        $msgErro = implode("<br>", $erros);
} else {
    //Carregar os dados da obra a ser alterada
    $id = 0;
    if(isset($_GET['id']))
        $id = $_GET['id'];

    $arte = $arteCont->buscarPorId($id);
    if(! $arte) {
        echo "ID da obra inválido!<br>";
        echo "<a href='listar.php'>Voltar</a>"; 
        exit;
    }
}

require_once(__DIR__ . "/form.php");
