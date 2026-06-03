<?php

class Conexao {

    private static ?PDO $conexao = null;
    private static string $host = "localhost";
    private static string $dbname = "db_biblioteca";
    private static string $user = "root";
    private static string $password = "";

    private function __construct() {}
    private function __clone() {}

    public static function getConexao(): PDO {
        if(self::$conexao == null) {
            try {
                $opcoes = array(
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                );

                self::$conexao = new PDO(
                    "mysql:host=" . self::$host . ";dbname=" . self::$dbname,
                    self::$user,
                    self::$password,
                    $opcoes
                );
            } catch(PDOException $e) {
                die("Erro de conexao: " . $e->getMessage());
            }
        }  
        return self::$conexao;
    }
}
?>