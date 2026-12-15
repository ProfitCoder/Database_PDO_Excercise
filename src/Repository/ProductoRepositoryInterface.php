<?php
    declare(strict_types=1);

    namespace Repositories;

    use Models\Producto;

    interface ProductoRepositoryInterface
    {
        /** @return Producto[] */
        public function findAllActivos(): array;
        
        /** Devuelve null si el producto no existe. */
        public function findById(int $id): ?Producto;
    }
