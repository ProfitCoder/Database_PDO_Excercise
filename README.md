# Database PDO Exercise

A coursework project for the second year of Web Application Development (DAW). It uses PHP and PDO to query a shop database, with an MVC structure and the repository pattern.

## Features

- A `DataBase` class that shares a PDO connection across repositories and centralizes prepared statements.
- A `Producto` model that determines whether a product is on offer and returns its final price.
- A `ProductoRepository` that maps database rows to `Producto` objects.
- Two product queries. `findAllActivos()` lists active products, and `findById()` looks up a product by ID.

## Project structure

| Path | Purpose |
| --- | --- |
| `src/Core/DataBase.php` | PDO connection, query execution, and result fetching |
| `src/Models/Producto.php` | Product model |
| `src/Repository/` | Product repository and its interface |
| `config/database.php` | Database connection settings |
| `pruebas/` | Test scripts for the database layer and product model |
| `public/index.php` | Application entry point |

## Getting started

1. Set up PHP 8.1 or later with the `pdo_mysql` extension and a MySQL or MariaDB server.
2. Create the `tienda` database using the schema and sample data from the course materials.
3. Set `DB_HOST`, `DB_DATABASE`, `DB_USER`, `DB_PASSWORD`, and `DB_CHARSET` in `config/database.php` to match your environment.
4. Run the checks from the project root using your PHP environment:

   ```bash
   php pruebas/db_pruebas.php
   php pruebas/crud_pruebas.php
   ```

`db_pruebas.php` checks the database layer. `crud_pruebas.php` checks the product model with and without a sale price.

## Project status

The product repository implements read operations. Creating, updating, and deleting products are planned for later steps.
