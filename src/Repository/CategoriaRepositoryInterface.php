<?php

    declare(strict_types=1);

    namespace Repository;

    interface CategoriaRepositoryInterface
    {
        public function findAll(): array;
    }