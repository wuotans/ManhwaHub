<?php
require_once 'vendor/autoload.php';

use MongoDB\Client;
use MongoDB\Driver\Exception\Exception as MongoDBException;

class Database {
    private static $instance = null;
    private $client;
    private $db;
    
    private function __construct() {
        try {
            $this->client = new Client(DB_HOST);
            $this->db = $this->client->selectDatabase(DB_NAME);
            // Testar a conexão
            $this->client->listDatabases();
        } catch (Exception $e) {
            die("Erro de conexão com MongoDB: " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
    
    public function getDb() {
        return $this->db;
    }
}
?>