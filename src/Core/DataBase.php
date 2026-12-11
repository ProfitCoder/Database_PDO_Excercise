<?php

    declare(strict_types=1);

    namespace Core;

use Exception;
use InvalidArgumentException;
    use PDO;
    use PDOException;
    use PDOStatement;
    use RuntimeException;

    final class DataBase
    {
        private ?PDO $connection = null;
        private ?PDOStatement $stmt = null;
        private static ?DataBase $instance = null;
        
        private function __construct(
            private readonly string $host = DB_HOST,
            // TODO: añade user, password, database y charset, igual que host
            private readonly string $user = DB_USER,
            private readonly string $password = DB_PASSWORD,
            private readonly string $database = DB_DATABASE,
            private readonly string $charset = DB_CHARSET,

        ) 
        {
            $this->connection = $this->connect();
        }
 
        private function connect(): PDO
        {
        
            try {
            // TODO: construye $dsn y el array $options (apartado 7.2)
            // TODO: devuelve new PDO(...)
            $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->database . ';charset=' . $this->charset;
            $opciones = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            
            try {
                $conexion = new PDO($dsn, $this->user, $this->password, $opciones);
            } 
            catch (PDOException $e) 
            {
                error_log('Error de conexión: ' . $e->getMessage());
                http_response_code(500);
                exit('Error crítico de conexión.');
            }

            return $conexion;
            }
                catch (PDOException $e) 
            {
                // TODO: lanza RuntimeException con mensaje genérico y previous: $e
                throw new RuntimeException('Error crítico de conexion', previous: $e);
            }
        }
        
        public static function getInstancia(): static
        {
            // TODO: si self::$instance es null, créala con new static()
            // TODO: devuelve la instancia
            if(self::$instance === null)
            {
                self::$instance = new static();
            }

            return self::$instance;
        }
    }
