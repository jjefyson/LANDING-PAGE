<?php
class Conexao {
    private static $instance;
    private const DB_HOST = 'localhost';
    private const DB_NAME = 'adoroFilme';
    private const DB_USER = 'root';
    private const DB_PASS = '';

    private function __construct() {}

    /**
     * Retorna uma única instância da conexão PDO.
     * @return PDO
     */
    public static function getInstance() {
        if (!isset(self::$instance)) {
            try {
                $dsn = 'mysql:host=' . self::DB_HOST . ';dbname=' . self::DB_NAME . ';charset=utf8';
                self::$instance = new PDO($dsn, self::DB_USER, self::DB_PASS, [
                    // Opções recomendadas para PDO
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]);
            } catch (PDOException $e) {
                // Em um ambiente de produção, registre o erro ao invés de mostrá-lo.
                echo 'Erro de Conexão: ' . $e->getMessage();
                exit();
            }
        }
        return self::$instance;
    }
}
?>