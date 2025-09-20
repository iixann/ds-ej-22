<?php
namespace App\Models;

use App\Database\Database;

class ProductoModel {
    private const NOMBRE_CLASE = ProductoModel::class;
    
    public $Id;
    public $Nombre;
    public $Precio;
    public $Stock;
    public $Categoria;
    public $CodigoBarra;
    protected $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function obtenerTodos() {
        $stmt = $this->db->prepare("SELECT * FROM Productos");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_CLASS, self::NOMBRE_CLASE);
    }

    public function obtenerPorId($id) {
        $stmt = $this->db->prepare("SELECT * FROM Productos WHERE Id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetchObject(self::NOMBRE_CLASE);
    }

    public function agregar($data) {
        $stmt = $this->db->prepare("INSERT INTO Productos (Nombre, Precio, Stock, Categoria, CodigoBarra) VALUES (:n, :p, :s, :c, :cb)");
        return $stmt->execute([
            'n' => $data['nombre'],
            'p' => $data['precio'],
            's' => $data['stock'],
            'c' => $data['categoria'],
            'cb' => $data['codigobarra']
        ]);
    }

    public function actualizar($id, $data) {
        $stmt = $this->db->prepare("UPDATE Productos SET Nombre = :n, Precio = :p, Stock = :s, Categoria = :c, CodigoBarra = :cb WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'n' => $data['nombre'],
            'p' => $data['precio'],
            's' => $data['stock'],
            'c' => $data['categoria'],
            'cb' => $data['codigobarra']
        ]);
    }

    public function eliminar($id) {
        $stmt = $this->db->prepare("DELETE FROM Productos WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
