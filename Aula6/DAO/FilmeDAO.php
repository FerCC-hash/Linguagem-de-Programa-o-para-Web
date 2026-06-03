<?php

require_once("model/Filme.php");

class FilmeDAO {
    private PDO $conexao;

    public function __construct(PDO $conexao) {
        $this->conexao = $conexao;
    }

    public function inserir(Filme $filme): bool {
        $sql = "INSERT INTO filmes (titulo, genero, classificacao, diretor, lancamento, duracao, capa)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stm = $this->conexao->prepare($sql);
        return $stm->execute([
            $filme->getTitulo(),
            $filme->getGenero(),
            $filme->getClassificacao(),
            $filme->getDiretor(),
            $filme->getLancamento(),
            $filme->getDuracao(),
            $filme->getCapa()
        ]);
    }

    public function listarTodos(): array {
        $sql = "SELECT * FROM filmes ORDER BY lancamento DESC";
        $stm = $this->conexao->prepare($sql);
        $stm->execute();
        $resultados = $stm->fetchAll();
        
        $filmes = [];
        foreach ($resultados as $row) {
            $filmes[] = new Filme(
                $row['id'],
                $row['titulo'],
                $row['genero'],
                $row['classificacao'],
                $row['diretor'],
                $row['lancamento'],
                $row['duracao'],
                $row['capa']
            );
        }
        return $filmes;
    }

    public function excluir(int $id): bool {
        $sql = "DELETE FROM filmes WHERE id = ?";
        $stm = $this->conexao->prepare($sql);
        return $stm->execute([$id]);
    }
}
?>