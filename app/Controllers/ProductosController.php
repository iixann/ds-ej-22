<?php
namespace App\Controllers;
use App\Models\ProductoModel;

class ProductosController {
    private $model;

    public function __construct() {
        $this->model = new ProductoModel();
    }

    public function index() {
        $productos = $this->model->obtenerTodos();
        $title = 'Lista de Productos';
        $css_specific = 'Productos';
        $content = '../app/Views/Productos/index.php';
        require '../app/Views/layout.php';
    }

    public function crear() {
        $title = 'Agregar Producto';
        $css_specific = 'persona';
        $content = '../app/Views/Productos/crear.php';
        require '../app/Views/layout.php';
    }

    public function guardar() {
        $this->model->agregar($_POST);
        header('Location: ' . BASE_URL . '/Productos');
    }

    public function editar($id) {
        $producto = $this->model->obtenerPorId($id);
        $css_specific = 'persona';
        $content = '../app/Views/Productos/editar.php';
        require  '../app/Views/layout.php';
    }

    public function actualizar($id) {
        $this->model->actualizar($id, $_POST);
        header('Location: ' . BASE_URL . '/Productos');
    }

    public function eliminar($id) {
        $this->model->eliminar($id);
        header('Location: ' . BASE_URL . '/Productos');
    }
}
