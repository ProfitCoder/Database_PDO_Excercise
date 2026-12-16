<?php

    declare(strict_types=1);

    namespace Repository;

    use Models\Producto;

    interface ProductoRepositoryInterface
    {
        /** @return Producto[] */
        public function findAllActivos(): array;

        public function findById(int $id): ?Producto;

        public function create(Producto $producto): int;

        public function update(Producto $producto): int;

        public function delete(int $id): int;

        public function desactivar(int $id): int;
    }