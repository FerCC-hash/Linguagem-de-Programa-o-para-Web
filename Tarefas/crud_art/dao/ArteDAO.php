<?php

require_once(__DIR__ . "/../util/Connection.php");
require_once(__DIR__ . "/../model/Arte.php");

class ArteDAO {

    public function list() {
        $sql = "SELECT * FROM obras_arte ORDER BY id DESC";

        $conn = Connection::getConnection();
        $stm = $conn->prepare($sql);
        $stm->execute();

        $dados = $stm->fetchAll();
        return $this->map($dados);
    }

    public function findById(int $id): ?Arte  {
        $sql = "SELECT * FROM obras_arte WHERE id = ?";

        $conn = Connection::getConnection();
        $stm = $conn->prepare($sql);
        $stm->execute([$id]);

        $dados = $stm->fetchAll();
        $obras = $this->map($dados);

        if(! empty($obras))
            return $obras[0];
        else
            return NULL;
    }

    public function insert(Arte $arte) {
        try {
            $sql = "INSERT INTO obras_arte 
                    (titulo, tipo_arte, nome_autor, data_publicacao, periodo_historico, link_imagem, descricao, nao_sei_informacoes)
                    VALUES 
                    (:titulo, :tipo_arte, :nome_autor, :data_publicacao, :periodo_historico, :link_imagem, :descricao, :nao_sei)";

            $conn = Connection::getConnection();
            $stm = $conn->prepare($sql);
            $stm->bindValue("titulo", $arte->getTitulo());
            $stm->bindValue("tipo_arte", $arte->getTipoArte());
            $stm->bindValue("nome_autor", $arte->getNomeAutor());
            $stm->bindValue("data_publicacao", $arte->getDataPublicacao());
            $stm->bindValue("periodo_historico", $arte->getPeriodoHistorico());
            $stm->bindValue("link_imagem", $arte->getLinkImagem());
            $stm->bindValue("descricao", $arte->getDescricao());
            $stm->bindValue("nao_sei", $arte->getNaoSeiInformacoes());
            $stm->execute();
            return "";
        } catch(PDOException $e) {
            $erro = "Erro ao salvar a obra de arte. Tente novamente.";
            if(AMB_DEV)
                $erro .= "<br>" . $e->getMessage();  
            return $erro;
        }
    }

    public function update(Arte $arte) {
        try {
            $sql = "UPDATE obras_arte 
                    SET titulo = :titulo, tipo_arte = :tipo_arte,
                    nome_autor = :nome_autor, data_publicacao = :data_publicacao,
                    periodo_historico = :periodo_historico, link_imagem = :link_imagem,
                    descricao = :descricao, nao_sei_informacoes = :nao_sei
                    WHERE id = :id";

            $conn = Connection::getConnection();
            $stm = $conn->prepare($sql);
            $stm->bindValue("titulo", $arte->getTitulo());
            $stm->bindValue("tipo_arte", $arte->getTipoArte());
            $stm->bindValue("nome_autor", $arte->getNomeAutor());
            $stm->bindValue("data_publicacao", $arte->getDataPublicacao());
            $stm->bindValue("periodo_historico", $arte->getPeriodoHistorico());
            $stm->bindValue("link_imagem", $arte->getLinkImagem());
            $stm->bindValue("descricao", $arte->getDescricao());
            $stm->bindValue("nao_sei", $arte->getNaoSeiInformacoes());
            $stm->bindValue("id", $arte->getId());

            $stm->execute();
            return "";
        } catch(PDOException $e) {
            $erro = "Erro ao salvar a obra de arte. Tente novamente.";
            if(AMB_DEV)
                $erro .= "<br>" . $e->getMessage();  
            return $erro;
        }
    }

    public function excluir(int $id) {
        try {
            $sql = "DELETE FROM obras_arte WHERE id = ?";

            $conn = Connection::getConnection();
            $stm = $conn->prepare($sql);
            $stm->execute([$id]);
            return "";

        } catch(PDOException $e) {
            $erro = "Erro ao excluir a obra de arte. Tente novamente.";
            if(AMB_DEV)
                $erro .= "<br>" . $e->getMessage();  
            return $erro;
        }
    }

    private function map(array $dados) {
        $obras = array();
        foreach($dados as $d) {
            $arte = new Arte();
            $arte->setId($d['id']);
            $arte->setTitulo($d["titulo"]);
            $arte->setTipoArte($d["tipo_arte"]);
            $arte->setNomeAutor($d["nome_autor"]);
            $arte->setDataPublicacao($d["data_publicacao"]);
            $arte->setPeriodoHistorico($d["periodo_historico"]);
            $arte->setLinkImagem($d["link_imagem"]);
            $arte->setDescricao($d["descricao"]);
            $arte->setNaoSeiInformacoes($d["nao_sei_informacoes"]);

            array_push($obras, $arte);
        }
        return $obras;
    }

}
