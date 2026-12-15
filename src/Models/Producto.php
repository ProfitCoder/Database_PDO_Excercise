<?php
    declare(strict_types=1);

    namespace Models;

    final class Producto
    {

        public function __construct(
            public ?int $id,
            public int $categoriaId,
            public string $nombre,
            // TODO: descripcion (puede ser NULL)
            public ?string $descripcion,
            // TODO: precio (¡un DECIMAL llega como string!)
            public string $precio,
            // TODO: precioOferta (puede ser NULL)
            public ?string $precioOferta,
            // TODO: stock
            public int $stock,
            public bool $activo = true,
            public ?string $imagen = null,
        ) 
        {}
        
        /** El precio de oferta si existe; si no, el precio normal. */
        public function precioFinal(): string
        {
            // TODO
            if($this->precioOferta !== null)
            {  
                return $this->precioOferta;
            }
            else
            {
                return $this->precio;
            }
        }

        public function enOferta(): bool
        {
            // TODO
            $enOferta = false;
            if($this->precioOferta !== null)
            {
                $enOferta = true;    
            }

            return $enOferta;
        }
    }
