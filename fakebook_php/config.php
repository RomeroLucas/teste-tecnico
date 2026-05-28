<?php
session_start();
define('ROOT_PATH', __DIR__);


class Database {
    private static $instance = null;
    private $pdo;
    
    private function __construct() {
        $host = 'localhost';
        $db   = 'fakebook';
        $user = 'root';
        $pass = '';
        $port = '3307';

        $this->pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_PERSISTENT => true 
        ]);

    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance->pdo;
    }

}

class Crypto {
    public static function encrypt($value) {
        $hash = password_hash($value, PASSWORD_DEFAULT);

        return $hash;
    }

    public static function validadte_password($password, $hash) : bool {
        return password_verify($password, $hash);
    }

    public static function generateToken() {
        $token = bin2hex(random_bytes(16));
        $hash = password_hash($token, PASSWORD_DEFAULT);

        return [
            'token' => $token,
            'hash' => $hash
        ];
    }
    
    public static function validateToken($token, $hash) : bool {
        return password_verify($token, $hash);
    }
}

class CustomAlerts {
    public static function showErrors($erro, $msg) {

        include_once ROOT_PATH . '/src/views/error.php';
    }
}

class ApiClient {
    private $ch;
    private $url;
    private $headers;

    // Construtor: inicializa o cURL
    public function __construct($url, $headers = []) {
        $this->url = $url;
        $this->headers = $headers;

        $this->ch = curl_init($this->url);
        curl_setopt($this->ch, CURLOPT_RETURNTRANSFER, true);

        if (!empty($this->headers)) {
            curl_setopt($this->ch, CURLOPT_HTTPHEADER, $this->headers);
        }
    }

    // Método para executar GET
    public function get() {
        $response = curl_exec($this->ch);
        if (curl_errno($this->ch)) {
            return "Erro: " . curl_error($this->ch);
        }
        return json_decode($response, true); // retorna como array
    }

    // Método para executar POST
    public function post($data) {
        curl_setopt($this->ch, CURLOPT_POST, true);
        curl_setopt($this->ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($this->ch);
        if (curl_errno($this->ch)) {
            return "Erro: " . curl_error($this->ch);
        }
        return json_decode($response, true);
    }

    // Fecha conexão ao destruir objeto
    public function __destruct() {
        curl_close($this->ch);
    }
}