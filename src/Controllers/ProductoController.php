<?php

    declare(strict_types=1);

    namespace Controllers;

    use Core\Pages;
    use Models\Producto;
    use Repository\CategoriaRepository;
    use Repository\CategoriaRepositoryInterface;
    use Repository\ProductoRepository;
    use Repository\ProductoRepositoryInterface;
    use Requests\ProductoRequest;
    use Throwable;

    final class ProductoController
    {
        private ProductoRepositoryInterface $productos;
        private CategoriaRepositoryInterface $categorias;

        public function __construct(
            ?ProductoRepositoryInterface $productos = null,
            ?CategoriaRepositoryInterface $categorias = null
        )
        {
            if ($productos === null)
            {
                $this->productos = new ProductoRepository();
            }
            else
            {
                $this->productos = $productos;
            }

            if ($categorias === null)
            {
                $this->categorias = new CategoriaRepository();
            }
            else
            {
                $this->categorias = $categorias;
            }
        }

        public function index(): void
        {
            $productos = $this->productos->findAllActivos();
            $categorias = $this->categorias->findAll();

            (new Pages())->render('producto/lista', [
                'productos' => $productos,
                'categorias' => $categorias,
            ]);
        }

        public function show(string $id): void
        {
            $producto = $this->buscarProducto($id);

            if ($producto === null || !$producto->activo)
            {
                $this->mostrar404();
                return;
            }

            (new Pages())->render('producto/detalle', [
                'producto' => $producto,
                'categorias' => $this->categorias->findAll(),
            ]);
        }

        public function create(): void
        {
            exigirAdmin();

            $categorias = $this->categorias->findAll();
            $this->mostrarFormulario($categorias);
        }

        public function store(): void
        {
            exigirAdmin();
            $this->guardarProducto();
        }

        public function edit(string $id): void
        {
            exigirAdmin();

            $producto = $this->buscarProducto($id);

            if ($producto === null)
            {
                $this->mostrar404();
                return;
            }

            $datos = [
                'nombre' => $producto->nombre,
                'categoria_id' => $producto->categoriaId,
                'descripcion' => $producto->descripcion,
                'precio' => $producto->precio,
                'stock' => $producto->stock,
            ];

            $categorias = $this->categorias->findAll();
            $this->mostrarFormulario($categorias, $datos, [], $producto->id);
        }

        public function update(string $id): void
        {
            exigirAdmin();

            $producto = $this->buscarProducto($id);

            if ($producto === null)
            {
                $this->mostrar404();
                return;
            }

            $this->guardarProducto($producto);
        }

        public function destroy(string $id): void
        {
            exigirAdmin();

            $producto = $this->buscarProducto($id);

            if ($producto === null || $producto->id === null)
            {
                $this->mostrar404();
                return;
            }

            $this->productos->desactivar($producto->id);
            redirect('productos');
        }

        private function buscarProducto(string $id): ?Producto
        {
            $idEntero = filter_var($id, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1],
            ]);

            if ($idEntero === false)
            {
                return null;
            }

            return $this->productos->findById($idEntero);
        }

        private function mostrar404(): void
        {
            http_response_code(404);
            ErrorController::show_error404();
        }

        private function guardarProducto(?Producto $productoExistente = null): void
        {
            $categorias = $this->categorias->findAll();
            $request = new ProductoRequest($_POST, array_keys($categorias));
            $datos = $request->datos();
            $id = $productoExistente?->id;

            if (!$request->esValido())
            {
                $this->mostrarFormulario($categorias, $datos, $request->errores(), $id);
                return;
            }

            $descripcion = $datos['descripcion'];

            if ($descripcion === '')
            {
                $descripcion = null;
            }

            try
            {
                if ($productoExistente === null)
                {
                    $producto = new Producto(
                        id: null,
                        categoriaId: $datos['categoria_id'],
                        nombre: $datos['nombre'],
                        descripcion: $descripcion,
                        precio: $datos['precio'],
                        precioOferta: null,
                        stock: $datos['stock'],
                    );

                    $idGuardado = $this->productos->create($producto);
                }
                else
                {
                    $producto = clone $productoExistente;
                    $producto->categoriaId = $datos['categoria_id'];
                    $producto->nombre = $datos['nombre'];
                    $producto->descripcion = $descripcion;
                    $producto->precio = $datos['precio'];
                    $producto->stock = $datos['stock'];

                    $this->productos->update($producto);
                    $idGuardado = $producto->id;
                }
            }
            catch (Throwable $e)
            {
                error_log((string) $e);

                $errores = ['general' => 'No se pudo guardar el producto.'];
                $this->mostrarFormulario($categorias, $datos, $errores, $id);
                return;
            }

            if ($producto->activo)
            {
                redirect('productos/' . $idGuardado);
            }

            redirect('productos');
        }

        private function mostrarFormulario(
            array $categorias,
            array $datos = [],
            array $errores = [],
            ?int $id = null
        ): void
        {
            (new Pages())->render('producto/formulario', [
                'categorias' => $categorias,
                'datos' => $datos,
                'errores' => $errores,
                'id' => $id,
            ]);
        }
    }