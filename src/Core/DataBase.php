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
            // TODO: construye $dsn y el array $options (apartado 7.2)
            // TODO: devuelve new PDO(...)
            $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->database . ';charset=' . $this->charset;
            $opciones = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            
            try 
            {
                $conexion = new PDO($dsn, $this->user, $this->password, $opciones);
            } 
            catch (PDOException $e) 
            {
                // TODO: lanza RuntimeException con mensaje genérico y previous: $e
                throw new RuntimeException('Error when try to connect to database', previous: $e);
            }

            return $conexion;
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

        public function execute(string $sql, array $params = []): bool
        {
            if ($this->connection === null)
            {
                throw new RuntimeException('La conexión está cerrada.');
            }

            $this->stmt = $this->connection->prepare($sql);

            foreach ($params as $key => $data) {
                if (!is_array($data) || !array_key_exists('value', $data)) {
                    throw new InvalidArgumentException("Falta 'value' en el parámetro $key.");
                }

                $value = $data['value'];
                $type = $data['type'] ?? match (true) {
                    is_null($value) => PDO::PARAM_NULL,
                    is_bool($value) => PDO::PARAM_BOOL,
                    is_int($value) => PDO::PARAM_INT,
                    default => PDO::PARAM_STR,
                };

                $this->stmt->bindValue($key, $value, $type);
            }

            return $this->stmt->execute();
        }

        /** Todos los registros del último execute() como array asociativo. */
        public function fetchAll(): array
        {
            // TODO: si no hay $this->stmt, devuelve []
            // TODO: lee todas las filas, cierra el cursor, pon $this->stmt a null y devuelve las filas

            if($this->stmt === null)
            {
                return [];
            }

            $filas = $this->stmt->fetchAll();
            $this->stmt->closeCursor();
            $this->stmt = null;

            return $filas;
        }

        /** Siguiente registro del último execute(), o null si no quedan. */
        public function fetchRow(): array|null
        {
            // TODO: si no hay $this->stmt, devuelve null
            // TODO: lee una fila. Si es false: cierra el cursor, stmt = null y devuelve null
            if ($this->stmt === null) 
            {
                return null;
            }

            $fila = $this->stmt->fetch();

            if ($fila === false) 
            {
                $this->stmt->closeCursor();
                $this->stmt = null;
                return null;
            }

            return $fila;
        }
        
        /** ID del último registro insertado. */
        public function lastInsertId(): int
        {
            // TODO
            return (int) $this->connection->lastInsertId();
        }
        
        /** Número de filas afectadas por el último execute(). */
        public function affectedRows(): int
        {
            if ($this->stmt === null)
            {
                return 0;
            }
            else
            {
                return $this->stmt->rowCount();
            }
        }

        //Cerrar la base de datos
        public function close(): void
        {
            $this->stmt = null;
            $this->connection = null;
            self::$instance = null;
        }

        public function beginTransaction(): void
        {
            if ($this->connection === null)
            {
                throw new RuntimeException('La conexión está cerrada.');
            }

            try
            {
                $this->connection->beginTransaction();
            }
            catch (PDOException $e)
            {
                throw new RuntimeException('Error al iniciar la transacción.', previous: $e);
            }
        }

        public function commit(): void
        {
            if ($this->connection === null)
            {
                throw new RuntimeException('La conexión está cerrada.');
            }

            try
            {
                $this->connection->commit();
            }
            catch (PDOException $e)
            {
                throw new RuntimeException('Error al confirmar la transacción.', previous: $e);
            }
        }

        public function rollBack(): void
        {
            if ($this->connection === null)
            {
                throw new RuntimeException('La conexión está cerrada.');
            }

            try
            {
                $this->connection->rollBack();
            }
            catch (PDOException $e)
            {
                throw new RuntimeException('Error al revertir la transacción.', previous: $e);
            }
        }

        public function inTransaction(): bool
        {
            if ($this->connection === null)
            {
                return false;
            }
            else
            {
                return $this->connection->inTransaction();
            }
        }
    }