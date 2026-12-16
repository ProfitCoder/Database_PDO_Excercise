<?php

    declare(strict_types=1);

    namespace Repository;

    use Core\DataBase;

    final class CategoriaRepository implements CategoriaRepositoryInterface
    {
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

        public function findAll(): array
        {
            $sql = 'SELECT id, nombre FROM categorias ORDER BY nombre';

            $this->db->execute($sql);
            $filas = $this->db->fetchAll();

            $categorias = [];

            foreach ($filas as $fila)
            {
                $id = (int) $fila['id'];
                $categorias[$id] = $fila['nombre'];
            }

            return $categorias;
        }
    }