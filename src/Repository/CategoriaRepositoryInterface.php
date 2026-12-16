<?php

    declare(strict_types=1);

    namespace Repository;

    interface CategoriaRepositoryInterface
    {
        /** Devuelve un array con el ID como clave y el nombre como valor. */
        public function findAll(): array;
    }