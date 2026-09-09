<?php

require_once(__DIR__ . "/config.php");

//Arquivo Connection.php
class Connection {

    private static ?PDO $conn = null;

    public static function getConnection() {

        if(self::$conn == null) {
            try {
                $opcoes = array(//Define o charset da conexão
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
                    //Define o tipo do erro como exceção 
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    //Define o tipo do retorno das consultas como array associativo
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC);

                //Cria a conexão...
                $strConn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME;
                
                self::$conn = new PDO($strConn, DB_USER, DB_PASSWORD, $opcoes);
            } catch(PDOException $e) {
                //Interrompe a execução com uma mensagem clara, em vez de continuar
                //com uma conexão nula (o que antes gerava um erro fatal confuso mais à frente)
                echo "<div style='font-family: sans-serif; max-width:700px; margin:40px auto;
                    border:1px solid #f5c2c7; background:#f8d7da; color:#842029; padding:20px; border-radius:6px;'>";
                echo "<h3>Erro ao conectar na base de dados</h3>";
                echo "<p>Verifique em <strong>util/config.php</strong> se:</p>";
                echo "<ul>";
                echo "<li>O serviço do MySQL está rodando (ex: iniciado no painel do XAMPP/WAMP);</li>";
                echo "<li>DB_HOST, DB_USER e DB_PASSWORD estão corretos para o seu ambiente;</li>";
                echo "<li>O banco <strong>" . DB_NAME . "</strong> já foi criado no phpMyAdmin.</li>";
                echo "</ul>";
                if(AMB_DEV)
                    echo "<p><small>Detalhes técnicos: " . htmlspecialchars($e->getMessage()) . "</small></p>";
                echo "</div>";
                exit;
            }
        }
        return self::$conn;
    } 
}
