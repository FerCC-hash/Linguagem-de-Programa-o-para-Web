<?php

//Mostrar erros do PHP
ini_set('display_errors', 1);
error_reporting(E_ALL);

//Configurar essas variáveis de acordo com o seu ambiente
define("DB_HOST", "localhost");
define("DB_NAME", "db_arte");
define("DB_USER", "root");
define("DB_PASSWORD", "");

//Configuração do ambiente
define("AMB_DEV", true);

//Configuração de acesso
//BASE_URL é calculado automaticamente a partir da pasta onde o projeto está,
//então funciona em qualquer subpasta do htdocs (ex: /crud_art, /tarefas/crud_art, etc.)
$diretorioProjeto = str_replace('\\', '/', dirname(__DIR__)); // pasta raiz do projeto (um nível acima de util/)
$diretorioRaizServidor = isset($_SERVER['DOCUMENT_ROOT']) 
    ? rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']), '/') 
    : '';

$baseUrlCalculada = $diretorioRaizServidor && str_starts_with($diretorioProjeto, $diretorioRaizServidor)
    ? substr($diretorioProjeto, strlen($diretorioRaizServidor))
    : '/crud_art'; // valor de reserva, caso não seja possível calcular

define("BASE_URL", $baseUrlCalculada);
