<?php

    declare(strict_types=1);

    namespace Requests;

    final class ProductoRequest
    {
        private array $errores = [];
        private array $datos = [];

        public function __construct(array $entrada, array $categoriasValidas)
        {
            $nombre = $this->leerTexto($entrada, 'nombre');
            $categoria = $this->leerTexto($entrada, 'categoria_id');
            $descripcion = $this->leerTexto($entrada, 'descripcion');
            $precio = $this->leerTexto($entrada, 'precio');
            $stock = $this->leerTexto($entrada, 'stock');

            $this->datos = [
                'nombre' => $nombre,
                'categoria_id' => $categoria,
                'descripcion' => $descripcion,
                'precio' => $precio,
                'stock' => $stock,
            ];

            if ($nombre === '')
            {
                $this->errores['nombre'] = 'El nombre es obligatorio.';
            }
            elseif (mb_strlen($nombre) > 150)
            {
                $this->errores['nombre'] = 'El nombre admite hasta 150 caracteres.';
            }

            $categoriaId = filter_var($categoria, FILTER_VALIDATE_INT);

            if ($categoriaId === false || !in_array($categoriaId, $categoriasValidas, true))
            {
                $this->errores['categoria_id'] = 'La categoría seleccionada no es válida.';
            }
            else
            {
                $this->datos['categoria_id'] = $categoriaId;
            }

            $precioNormalizado = str_replace(',', '.', $precio);

            if (
                !preg_match('/^\d{1,8}(?:\.\d{1,2})?$/', $precioNormalizado)
                || trim($precioNormalizado, '0.') === ''
            )
            {
                $this->errores['precio'] = 'El precio debe ser un número positivo con hasta 2 decimales.';
            }
            else
            {
                $partes = explode('.', $precioNormalizado);
                $decimales = $partes[1] ?? '';
                $this->datos['precio'] = $partes[0] . '.' . str_pad($decimales, 2, '0');
            }

            $stockEntero = filter_var($stock, FILTER_VALIDATE_INT);

            if ($stockEntero === false || $stockEntero < 0 || $stockEntero > 4294967295)
            {
                $this->errores['stock'] = 'El stock debe ser un número entero igual o mayor que 0.';
            }
            else
            {
                $this->datos['stock'] = $stockEntero;
            }
        }

        private function leerTexto(array $entrada, string $campo): string
        {
            $valor = $entrada[$campo] ?? '';

            if (is_string($valor))
            {
                return trim($valor);
            }
            else
            {
                return '';
            }
        }

        public function esValido(): bool
        {
            return $this->errores === [];
        }

        public function errores(): array
        {
            return $this->errores;
        }

        public function datos(): array
        {
            return $this->datos;
        }
    }