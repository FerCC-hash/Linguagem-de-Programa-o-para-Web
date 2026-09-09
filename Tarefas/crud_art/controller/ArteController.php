<?php

require_once(__DIR__ . "/../dao/ArteDAO.php");
require_once(__DIR__ . "/../service/ArteService.php");

class ArteController {

    private ArteDAO $arteDAO;
    private ArteService $arteService;

    public function __construct() {
        $this->arteDAO = new ArteDAO();
        $this->arteService = new ArteService();
    }

    public function listar() {
        return $this->arteDAO->list();
    }

    public function buscarPorId(int $id) {
        return $this->arteDAO->findById($id);
    }

    public function inserir($arte) {
        //Validar os dados
        $erros = $this->arteService->validar($arte);

        //Persistir os dados
        if(empty($erros)) {
            $erroDAO = $this->arteDAO->insert($arte);
            if($erroDAO)
               array_push($erros, $erroDAO); 
        }

        return $erros;
    }

    public function alterar($arte) {
        //Validar os dados
        $erros = $this->arteService->validar($arte);

        //Persistir os dados
        if(empty($erros)) {
            $erroDAO = $this->arteDAO->update($arte);
            if($erroDAO)
               array_push($erros, $erroDAO); 
        }

        return $erros;
    }

    public function excluir(int $id) {
        return $this->arteDAO->excluir($id);
    }

}
