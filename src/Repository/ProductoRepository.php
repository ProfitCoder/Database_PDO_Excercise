<?php
    declare(strict_types=1);

    namespace Repositories;

    use Core\DataBase;
    use Models\Producto;

    final class ProductoRepository implements ProductoRepositoryInterface
    {
        private const COLUMNAS = 'id, categoria_id, nombre, descripcion, precio, precio_oferta, stock, activo, imagen';
        private DataBase $db;
    
        public function __construct(?DataBase $db = null)
        {
            // TODO: guarda $db, o DataBase::getInstancia() si es null
            if($db === null)
            {
                $this->db = DataBase::getInstancia();
            }
            else
            {
                $this->db = $db;
            }
        }
        
        /** @return Producto[] */
        
        public function findAllActivos(): array
        {
            $sql = 'SELECT ' . self::COLUMNAS . ' FROM productos WHERE activo = 1 ORDER BY nombre';
            // TODO: ejecuta, lee con fetchAll() y convierte cada fila con hidratar()
            
            $this->db->execute($sql);

            $productos = [];

            foreach ($this->db->fetchAll() as $fila) {
                $productos[] = $this->hidratar($fila);
            }

            return $productos;
        }
        
        public function findById(int $id): ?Producto
        {
            $sql = 'SELECT ' . self::COLUMNAS . ' FROM productos WHERE id = :id';
            // TODO: ejecuta con el parámetro :id, lee las filas y devuelve el Producto o null

            $this->db->execute($sql, [':id' => ['value' => $id]]);

            $filas = $this->db->fetchAll();

            if ($filas === []) 
            {
                return null;
            }

            return $this->hidratar($filas[0]);
        }
        
        /** Convierte una fila de la base de datos en un objeto Producto. */
        private function hidratar(array $fila): Producto
        {
            // TODO: new Producto(...) con argumentos con nombre
            return new Producto(
                id: (int) $fila['id'],
                categoriaId: $fila['categoria_id'],
                nombre: $fila['nombre'],
                descripcion: $fila['descripcion'],
                precio: (string) $fila['precio'],
                precioOferta: $fila['precio_oferta'] ?? null,
                stock: $fila['stock'],
                activo: $fila['activo'],
                imagen: $fila['imagen']
            );
        }
    }