<?php

require_once(__DIR__ . "/../model/Arte.php");

class ArteService {

    const MAX_PALAVRAS_DESCRICAO = 150;

    public function validar(Arte $arte) {
        $erros = array();

        $naoSei = $arte->getNaoSeiInformacoes() == 'S';

        if($naoSei) {
            //Modo "Não sei as informações": só exige a foto (link) e a descrição da obra
            if(! $arte->getLinkImagem())
                array_push($erros, "Informe o link da imagem da obra!");

            if(! $arte->getDescricao())
                array_push($erros, "Escreva um textinho descrevendo a obra!");
        } else {
            //Modo completo: exige os dados normais da obra
            if(! $arte->getTitulo())
                array_push($erros, "Informe o título da obra!");

            if(! $arte->getTipoArte())
                array_push($erros, "Informe o tipo da arte!");

            if(! $arte->getNomeAutor())
                array_push($erros, "Informe o nome do autor!");

            if(! $arte->getDataPublicacao())
                array_push($erros, "Informe a data de publicação da obra!");

            if(! $arte->getPeriodoHistorico())
                array_push($erros, "Informe o período histórico (ou selecione a opção \"Não sei o período\")!");
        }

        //A descrição, quando preenchida, não pode passar de 150 palavras
        if($arte->getDescricao()) {
            $qtdPalavras = count(preg_split('/\s+/', trim($arte->getDescricao()), -1, PREG_SPLIT_NO_EMPTY));
            if($qtdPalavras > self::MAX_PALAVRAS_DESCRICAO)
                array_push($erros, "A descrição deve ter no máximo " . self::MAX_PALAVRAS_DESCRICAO . 
                    " palavras (você escreveu " . $qtdPalavras . ").");
        }

        return $erros;
    }

}
