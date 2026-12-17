<?php
 
namespace App\database;
 
use PDO;
use PDOException;
use RuntimeException;
use App\Repository\CritiqueRepository;

class Database
{
    private static ?PDO $connection = null;
 
    public static function getConnection()
    {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '3306';
        #$port = getenv('DB_PORT') ?: '8888';#
        $dbname = getenv('DB_NAME') ?: 'filmoracritz';
        $username = getenv('DB_USER') ?: 'root';
        $password = getenv('DB_PASSWORD') ?: '';
 
        $dsn = "mysql:host=" . $host . ";port=" . $port . ";dbname=" . $dbname . ";charset=utf8mb4";
 
        try {
       
            if (self::$connection === null) {
                self::$connection = new PDO($dsn, $username, $password, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]);
            }
 
            return self::$connection;
           
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
 
            throw new RuntimeException('Connexion à la base impossible.');
        }
    }
 
 
}
 
?>