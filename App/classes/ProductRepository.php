<?php

namespace Abdallah\Pms\Classes;

use Exception;
use PDO;
use PDOException;

class ProductRepository
{
    public function __construct(private PDO $db) {}


    public function create(array $data)
    {
        $name = $data['name'];
        $price = $data['price'];
        $brand = $data['brand'];
        $description = $data['description'];
        $image = $data['image'];
        $discount = $data['discount'];

        try {
            $stmt = $this->db->prepare("INSERT INTO products ( name, price, brand, description, image, discount)
                                    VALUES (?,?,?,?,?,?)");
            $result = $stmt->execute([$name, $price, $brand, $description, $image, $discount]);
            if ($result) {
                return 'Product Added Successfully';
            }
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }
    public function find(int $id)
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM products WHERE id =?");
            $result = $stmt->execute([$id]);
            if ($result) {
                return $stmt->fetch(PDO::FETCH_ASSOC);
            }
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }
    public function getAllProducts()
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM products");
            $result = $stmt->execute();
            if ($result) {
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }
    public function update(int $id, array $data)
    {
        try {
            $stmt = $this->db->prepare("UPDATE products SET name = ?, price = ?, brand = ?, description = ?, image = ?, discount = ? WHERE id = ?;");
            $result = $stmt->execute([
                $data['name'],
                $data['price'],
                $data['brand'],
                $data['description'],
                $data['image'],
                $data['discount'],
                $id
            ]);
            return $result;
        } catch (Exception $e) {
            echo $e->getMessage();
        }
    }
    public function updateColumn(string $column, string | int | float $value, int $id)
    {
        $allowedColumn = ['name', 'price', 'brand', 'description', 'image', 'discount'];
        try {
            if (in_array($column, $allowedColumn)) {
                $stmt = $this->db->prepare("UPDATE products SET $column = ? WHERE id = ?;");
                $result = $stmt->execute([$value, $id]);
                return $result;
            } else {
                throw new Exception("Invalid column");
            }
        } catch (Exception $e) {
            echo $e->getMessage();
        }
    }
    public function delete(int $id)
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = ?');
        $result = $stmt->execute([$id]);
    }
}
