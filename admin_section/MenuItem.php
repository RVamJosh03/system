<?php
class MenuItem
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }
    public function getAll()
    {
        $stmt = $this->conn->query('SELECT * FROM menu_item');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getById($id)
    {
        $stmt = $this->conn->prepare('SELECT * FROM menu_item WHERE Menu_Item_ID=?');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function add($data)
    {
        $stmt = $this->conn->prepare('INSERT INTO menu_item (Dish_Name, Category, Price, Description) VALUES (?, ?, ?, ?)');
        return $stmt->execute([
            $data['dish'],
            $data['category'],
            $data['price'],
            $data['description'] ?? ''
        ]);
    }
    public function update($id, $data)
    {
        $stmt = $this->conn->prepare('UPDATE menu_item SET Dish_Name=?, Category=?, Price=?, Description=? WHERE Menu_Item_ID=?');
        return $stmt->execute([
            $data['dish'],
            $data['category'],
            $data['price'],
            $data['description'] ?? '',
            $id
        ]);
    }
    public function delete($id)
    {
        $stmt = $this->conn->prepare('DELETE FROM menu_item WHERE Menu_Item_ID=?');
        return $stmt->execute([$id]);
    }
}
