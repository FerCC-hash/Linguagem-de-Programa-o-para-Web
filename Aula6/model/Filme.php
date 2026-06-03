<?php

class Filme {
    private ?int $id;
    private ?string $titulo;
    private ?string $genero;
    private ?string $classificacao;
    private ?string $diretor;
    private ?int $lancamento;
    private ?int $duracao;
    private ?string $capa;
    private array $erros = [];

    public function __construct(
        ?int $id = null,
        ?string $titulo = null,
        ?string $genero = null,
        ?string $classificacao = null,
        ?string $diretor = null,
        ?int $lancamento = null,
        ?int $duracao = null,
        ?string $capa = null
    ) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->genero = $genero;
        $this->classificacao = $classificacao;
        $this->diretor = $diretor;
        $this->lancamento = $lancamento;
        $this->duracao = $duracao;
        $this->capa = $capa;
    }

    public function getId(): ?int { return $this->id; }
    public function getTitulo(): ?string { return $this->titulo; }
    public function getGenero(): ?string { return $this->genero; }
    public function getClassificacao(): ?string { return $this->classificacao; }
    public function getDiretor(): ?string { return $this->diretor; }
    public function getLancamento(): ?int { return $this->lancamento; }
    public function getDuracao(): ?int { return $this->duracao; }
    public function getCapa(): ?string { return $this->capa; }
    public function getErros(): array { return $this->erros; }

    public function setId(int $id): void { $this->id = $id; }
    public function setTitulo(string $titulo): void { $this->titulo = trim($titulo); }
    public function setGenero(string $genero): void { $this->genero = trim($genero); }
    public function setClassificacao(string $classificacao): void { $this->classificacao = trim($classificacao); }
    public function setDiretor(string $diretor): void { $this->diretor = trim($diretor); }
    public function setLancamento(int $lancamento): void { $this->lancamento = $lancamento; }
    public function setDuracao(int $duracao): void { $this->duracao = $duracao; }
    public function setCapa(?string $capa): void { $this->capa = $capa ? trim($capa) : null; }

    public static function getGeneros(): array {
        return [
            'D' => 'Drama',
            'F' => 'Ficção',
            'R' => 'Romance',
            'A' => 'Ação',
            'C' => 'Comedia'
        ];
    }

    public static function getClassificacoes(): array {
        return [
            'L' => 'Livre',
            '10' => '10 anos',
            '12' => '12 anos',
            '14' => '14 anos',
            '16' => '16 anos',
            '18' => '18 anos'
        ];
    }

    public function getNomeGenero(): string {
        $generos = self::getGeneros();
        return $generos[$this->genero] ?? 'Desconhecido';
    }

    public function getNomeClassificacao(): string {
        $classificacoes = self::getClassificacoes();
        return $classificacoes[$this->classificacao] ?? 'Desconhecida';
    }

    public function validar(bool $verificarDuplicado = false, ?PDO $conexao = null): bool {
        $this->erros = [];
        $anoAtual = date("Y");

        if (!$this->titulo) {
            $this->erros[] = "Informe o titulo!";
        } else {
            $tamanhoTitulo = strlen($this->titulo);
            if ($tamanhoTitulo < 3) {
                $this->erros[] = "O titulo deve ter no minimo 3 caracteres!";
            } elseif ($tamanhoTitulo > 100) {
                $this->erros[] = "O titulo deve ter no maximo 100 caracteres!";
            } elseif ($verificarDuplicado && $conexao) {
                $sqlVerifica = "SELECT * FROM filmes WHERE titulo = ?";
                if ($this->id) {
                    $sqlVerifica .= " AND id != ?";
                }
                $stmVerifica = $conexao->prepare($sqlVerifica);
                if ($this->id) {
                    $stmVerifica->execute([$this->titulo, $this->id]);
                } else {
                    $stmVerifica->execute([$this->titulo]);
                }
                $resultado = $stmVerifica->fetchAll();
                
                if (count($resultado) > 0) {
                    $this->erros[] = "Este titulo ja esta cadastrado! Titulo duplicado: " . $this->titulo;
                }
            }
        }
        
        if (!$this->genero) {
            $this->erros[] = "Selecione o genero!";
        } elseif (!array_key_exists($this->genero, self::getGeneros())) {
            $this->erros[] = "Genero invalido!";
        }
        
        if (!$this->classificacao) {
            $this->erros[] = "Selecione a classificacao indicativa!";
        } elseif (!array_key_exists($this->classificacao, self::getClassificacoes())) {
            $this->erros[] = "Classificação invalida!";
        }
        
        if (!$this->diretor) {
            $this->erros[] = "Informe o diretor!";
        } elseif (strlen($this->diretor) < 3) {
            $this->erros[] = "O nome do diretor deve ter no minimo 3 caracteres!";
        } elseif (strlen($this->diretor) > 70) {
            $this->erros[] = "O nome do diretor deve ter no maximo 70 caracteres!";
        }
        
        if (!$this->lancamento) {
            $this->erros[] = "Informe o ano de lancamento!";
        } else {
            if ($this->lancamento < 1888) {
                $this->erros[] = "Ano de lancamento invalido! O cinema comecou em 1888.";
            } elseif ($this->lancamento > $anoAtual) {
                $this->erros[] = "Ano de lancamento nao pode ser no futuro!";
            }
        }
        
        if (!$this->duracao) {
            $this->erros[] = "Informe a duração do filme!";
        } else {
            if ($this->duracao < 1) {
                $this->erros[] = "A duração deve ser maior que zero!";
            } elseif ($this->duracao > 600) {
                $this->erros[] = "A duração nao pode ultrapassar 600 minutos (10 horas)!";
            }
        }
        
        if ($this->capa && !filter_var($this->capa, FILTER_VALIDATE_URL)) {
            $this->erros[] = "A URL da capa nao e valida!";
        }
        
        return empty($this->erros);
    }
}
?>