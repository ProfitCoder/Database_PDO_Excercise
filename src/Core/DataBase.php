<?php

    declare(strict_types=1);

    namespace Core;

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
        ) 
        {
            $this->connection = $this->connect();
        }
 
        private function connect(): PDO
        {
        
            try {
            // TODO: construye $dsn y el array $options (apartado 7.2)
            // TODO: devuelve new PDO(...)
        }
            catch (PDOException $e) 
        {
        // TODO: lanza RuntimeException con mensaje genérico y previous: $e
        }
        }
        
        public static function getInstancia(): static
        {
        // TODO: si self::$instance es null, créala con new static()
        // TODO: devuelve la instancia
        }
    }
