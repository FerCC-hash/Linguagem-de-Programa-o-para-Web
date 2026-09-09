<?php

class Arte {

    //Lista de tipos de arte aceitos
    public const TIPOS = [
        "quadro"    => "Quadro",
        "escultura" => "Escultura",
        "arte_rua"  => "Arte de Rua",
        "outro"     => "Outro",
    ];

    //Lista de períodos históricos da arte
    public const PERIODOS = [
        "pre_historica"          => "Arte Pré-Histórica (até c. 4000 a.C.)",
        "antiga"                 => "Arte Antiga (c. 4000 a.C. – 476 d.C.)",
        "medieval"                => "Arte Medieval (c. 476 – 1400)",
        "renascentista"          => "Arte Renascentista (séc. XV – XVI)",
        "barroco_rococo"         => "Barroco e Rococó (séc. XVII – XVIII)",
        "neoclassico_romantismo" => "Neoclassicismo e Romantismo (séc. XVIII – XIX)",
        "realismo_moderna"       => "Realismo e Arte Moderna (séc. XIX – meados do séc. XX)",
        "contemporanea"          => "Arte Contemporânea (pós-1945 – presente)",
        "nao_sei"                => "Não sei o período",
    ];

    //Atributos
    private ?int $id = null;
    private ?string $titulo = null;
    private ?string $tipoArte = null;
    private ?string $nomeAutor = null;
    private ?string $dataPublicacao = null;
    private ?string $periodoHistorico = null;
    private ?string $linkImagem = null;
    private ?string $descricao = null;
    private ?string $naoSeiInformacoes = null; // 'S' ou 'N'

    //GETs e SETs
    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): self
    {
        $this->id = $id;

        return $this;
    }

    public function getTitulo(): ?string
    {
        return $this->titulo;
    }

    public function setTitulo(?string $titulo): self
    {
        $this->titulo = $titulo;

        return $this;
    }

    public function getTipoArte(): ?string
    {
        return $this->tipoArte;
    }

    public function getTipoArteDesc(): ?string
    {
        return self::TIPOS[$this->tipoArte] ?? "";
    }

    public function setTipoArte(?string $tipoArte): self
    {
        $this->tipoArte = $tipoArte;

        return $this;
    }

    public function getNomeAutor(): ?string
    {
        return $this->nomeAutor;
    }

    public function setNomeAutor(?string $nomeAutor): self
    {
        $this->nomeAutor = $nomeAutor;

        return $this;
    }

    public function getDataPublicacao(): ?string
    {
        return $this->dataPublicacao;
    }

    public function setDataPublicacao(?string $dataPublicacao): self
    {
        $this->dataPublicacao = $dataPublicacao;

        return $this;
    }

    public function getPeriodoHistorico(): ?string
    {
        return $this->periodoHistorico;
    }

    public function getPeriodoHistoricoDesc(): ?string
    {
        return self::PERIODOS[$this->periodoHistorico] ?? "";
    }

    public function setPeriodoHistorico(?string $periodoHistorico): self
    {
        $this->periodoHistorico = $periodoHistorico;

        return $this;
    }

    public function getLinkImagem(): ?string
    {
        return $this->linkImagem;
    }

    public function setLinkImagem(?string $linkImagem): self
    {
        $this->linkImagem = $linkImagem;

        return $this;
    }

    public function getDescricao(): ?string
    {
        return $this->descricao;
    }

    public function setDescricao(?string $descricao): self
    {
        $this->descricao = $descricao;

        return $this;
    }

    public function getNaoSeiInformacoes(): ?string
    {
        return $this->naoSeiInformacoes;
    }

    public function getNaoSeiInformacoesDesc(): ?string
    {
        if($this->naoSeiInformacoes == 'S')
            return "Sim";
        else if($this->naoSeiInformacoes == 'N')
            return "Não";

        return "";
    }

    public function setNaoSeiInformacoes(?string $naoSeiInformacoes): self
    {
        $this->naoSeiInformacoes = $naoSeiInformacoes;

        return $this;
    }
}
