<?php

    declare(strict_types=1);

    namespace Repository;

    use Core\DataBase;
    use InvalidArgumentException;
    use Models\Producto;

    final class ProductoRepository implements ProductoRepositoryInterface
    {
        private const COLUMNAS =
            'id, categoria_id, nombre, descripcion, precio, precio_oferta, stock, activo, imagen';

        private DataBase $db;

        public function __construct(?DataBase $db = null)
        {
            if ($db === null)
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
            $sql = 'SELECT ' . self::COLUMNAS . '
                    FROM productos
                    WHERE activo = 1
                    ORDER BY nombre';

            $this->db->execute($sql);

            $filas = $this->db->fetchAll();

            $productos = [];

            foreach ($filas as $fila)
            {
                $productos[] = $this->hidratar($fila);
            }

            return $productos;
        }

        public function findById(int $id): ?Producto
        {
            $sql = 'SELECT ' . self::COLUMNAS . '
                    FROM productos
                    WHERE id = :id';

            $parametros = [
                ':id' => ['value' => $id],
            ];

            $this->db->execute($sql, $parametros);
            $filas = $this->db->fetchAll();

            if ($filas === [])
            {
                return null;
            }
            else
            {
                return $this->hidratar($filas[0]);
            }
        }

        public function create(Producto $producto): int
        {
            $sql = 'INSERT INTO productos
                        (categoria_id, nombre, descripcion, precio, precio_oferta, stock, activo, imagen)
                    VALUES
                        (:categoria_id, :nombre, :descripcion, :precio, :precio_oferta, :stock, :activo, :imagen)';

            $parametros = [
                ':categoria_id' => ['value' => $producto->categoriaId],
                ':nombre' => ['value' => $producto->nombre],
                ':descripcion' => ['value' => $producto->descripcion],
                ':precio' => ['value' => $producto->precio],
                ':precio_oferta' => ['value' => $producto->precioOferta],
                ':stock' => ['value' => $producto->stock],
                ':activo' => ['value' => $producto->activo],
                ':imagen' => ['value' => $producto->imagen],
            ];

            $this->db->execute($sql, $parametros);
            $id = $this->db->lastInsertId();

            return $id;
        }

        public function update(Producto $producto): int
        {
            if ($producto->id === null)
            {
                throw new InvalidArgumentException('El producto necesita un ID para actualizarse.');
            }

            $sql = 'UPDATE productos
                    SET 
                        categoria_id = :categoria_id,
                        nombre = :nombre,
                        descripcion = :descripcion,
                        precio = :precio,
                        precio_oferta = :precio_oferta,
                        stock = :stock,
                        activo = :activo,
                        imagen = :imagen
                    WHERE id = :id';

            $parametros = [
                ':categoria_id' => ['value' => $producto->categoriaId],
                ':nombre' => ['value' => $producto->nombre],
                ':descripcion' => ['value' => $producto->descripcion],
                ':precio' => ['value' => $producto->precio],
                ':precio_oferta' => ['value' => $producto->precioOferta],
                ':stock' => ['value' => $producto->stock],
                ':activo' => ['value' => $producto->activo],
                ':imagen' => ['value' => $producto->imagen],
                ':id' => ['value' => $producto->id],
            ];

            $this->db->execute($sql, $parametros);

            $filasAfectadas = $this->db->affectedRows();

            return $filasAfectadas;
        }

        public function delete(int $id): int
        {
            $sql = 'DELETE FROM productos WHERE id = :id';

            $parametros = [
                ':id' => ['value' => $id],
            ];

            $this->db->execute($sql, $parametros);
            $filasAfectadas = $this->db->affectedRows();

            return $filasAfectadas;
        }

        public function desactivar(int $id): int
        {
            $sql = 'UPDATE productos SET activo = 0 WHERE id = :id';

            $parametros = [
                ':id' => ['value' => $id],
            ];

            $this->db->execute($sql, $parametros);
            
            $filasAfectadas = $this->db->affectedRows();

            return $filasAfectadas;
        }

        private function hidratar(array $fila): Producto
        {
            if ($fila['precio_oferta'] === null)
            {
                $precioOferta = null;
            }
            else
            {
                $precioOferta = (string) $fila['precio_oferta'];
            }

            $producto = new Producto(
                id: (int) $fila['id'],
                categoriaId: (int) $fila['categoria_id'],
                nombre: $fila['nombre'],
                descripcion: $fila['descripcion'],
                precio: (string) $fila['precio'],
                precioOferta: $precioOferta,
                stock: (int) $fila['stock'],
                activo: (bool) $fila['activo'],
                imagen: $fila['imagen'],
            );

            return $producto;
        }
    }