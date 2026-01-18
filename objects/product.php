<?php
class ProductLdbt{
    private $connLdbt;
    public $idLdbt;
    public $nameLdbt;
    public $descriptionLdbt;
    public $priceLdbt;
    public $category_idLdbt;
    public $category_nameLdbt;
    public $createdLdbt;

    public function __construct($dbLdbt){
        $this->connLdbt = $dbLdbt;
    }

    function readallLdbt(){
        $queryLdbt = "SELECT
            c.name as category_name, p.id, p.name, p.description, p.price, p.category_id, p.created
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            ORDER BY p.created DESC";
        
        $stmtLdbt = $this->connLdbt->prepare($queryLdbt);
        $stmtLdbt->execute();
        return $stmtLdbt;
    }

    function readOneLdbt(){
        $queryLdbt = "SELECT
            c.name as category_name, p.id, p.name, p.description, p.price, p.category_id, p.created
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.id = ?";
        
        $stmtLdbt = $this->connLdbt->prepare($queryLdbt);
        $stmtLdbt->bindParam(1, $this->idLdbt);
        $stmtLdbt->execute();
        
        $rowLdbt = $stmtLdbt->fetch(PDO::FETCH_ASSOC);
        $this->nameLdbt = $rowLdbt['name'];
        $this->priceLdbt = $rowLdbt['price'];
        $this->descriptionLdbt = $rowLdbt['description'];
        $this->category_idLdbt = $rowLdbt['category_id'];
        $this->category_nameLdbt = $rowLdbt['category_name'];
    }

    function createLdbt(){
        $queryLdbt = "INSERT INTO products SET
            name=:nameLdbt,
            price=:priceLdbt,
            description=:descriptionLdbt,
            category_id=:category_idLdbt,
            created=:createdLdbt";
        
        $stmtLdbt = $this->connLdbt->prepare($queryLdbt);
        
        $this->nameLdbt = htmlspecialchars(strip_tags($this->nameLdbt));
        $this->priceLdbt = htmlspecialchars(strip_tags($this->priceLdbt));
        $this->descriptionLdbt = htmlspecialchars(strip_tags($this->descriptionLdbt));
        $this->category_idLdbt = htmlspecialchars(strip_tags($this->category_idLdbt));
        $this->createdLdbt = htmlspecialchars(strip_tags($this->createdLdbt));
        
        $stmtLdbt->bindParam(":nameLdbt", $this->nameLdbt);
        $stmtLdbt->bindParam(":priceLdbt", $this->priceLdbt);
        $stmtLdbt->bindParam(":descriptionLdbt", $this->descriptionLdbt);
        $stmtLdbt->bindParam(":category_idLdbt", $this->category_idLdbt);
        $stmtLdbt->bindParam(":createdLdbt", $this->createdLdbt);
        
        if($stmtLdbt->execute()){
            return true;
        }
        return false;
    }

    function updateLdbt(){
        $queryLdbt = "UPDATE products SET
            name = :nameLdbt,
            price = :priceLdbt,
            description = :descriptionLdbt,
            category_id = :category_idLdbt
            WHERE id = :idLdbt";
        
        $stmtLdbt = $this->connLdbt->prepare($queryLdbt);
        
        $this->nameLdbt = htmlspecialchars(strip_tags($this->nameLdbt));
        $this->priceLdbt = htmlspecialchars(strip_tags($this->priceLdbt));
        $this->descriptionLdbt = htmlspecialchars(strip_tags($this->descriptionLdbt));
        $this->category_idLdbt = htmlspecialchars(strip_tags($this->category_idLdbt));
        $this->idLdbt = htmlspecialchars(strip_tags($this->idLdbt));
        
        $stmtLdbt->bindParam(':nameLdbt', $this->nameLdbt);
        $stmtLdbt->bindParam(':priceLdbt', $this->priceLdbt);
        $stmtLdbt->bindParam(':descriptionLdbt', $this->descriptionLdbt);
        $stmtLdbt->bindParam(':category_idLdbt', $this->category_idLdbt);
        $stmtLdbt->bindParam(':idLdbt', $this->idLdbt);
        
        if($stmtLdbt->execute()){
            return true;
        }
        return false;
    }

    function deleteLdbt(){
        $queryLdbt = "DELETE FROM products WHERE id = ?";
        $stmtLdbt = $this->connLdbt->prepare($queryLdbt);
        $this->idLdbt = htmlspecialchars(strip_tags($this->idLdbt));
        $stmtLdbt->bindParam(1, $this->idLdbt);
        
        if($stmtLdbt->execute()){
            return true;
        }
        return false;
    }

    public function readPagingLdbt($from_record_numLdbt, $records_per_pageLdbt){
        $queryLdbt = "SELECT
            c.name as category_name, p.id, p.name, p.description, p.price, p.category_id, p.created
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            ORDER BY p.created DESC
            LIMIT ?, ?";
        
        $stmtLdbt = $this->connLdbt->prepare($queryLdbt);
        $stmtLdbt->bindParam(1, $from_record_numLdbt, PDO::PARAM_INT);
        $stmtLdbt->bindParam(2, $records_per_pageLdbt, PDO::PARAM_INT);
        $stmtLdbt->execute();
        return $stmtLdbt;
    }

    public function countLdbt(){
        $queryLdbt = "SELECT COUNT(*) as total_rows FROM products";
        $stmtLdbt = $this->connLdbt->prepare($queryLdbt);
        $stmtLdbt->execute();
        $rowLdbt = $stmtLdbt->fetch(PDO::FETCH_ASSOC);
        return $rowLdbt['total_rows'];
    }

    function searchLdbt($keywordsLdbt){
        $queryLdbt = "SELECT
            c.name as category_name, p.id, p.name, p.description, p.price, p.category_id, p.created
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.name LIKE ? OR p.description LIKE ? OR c.name LIKE ?
            ORDER BY p.created DESC";
        
        $stmtLdbt = $this->connLdbt->prepare($queryLdbt);
        $keywordsLdbt = htmlspecialchars(strip_tags($keywordsLdbt));
        $keywordsLdbt = "%{$keywordsLdbt}%";
        
        $stmtLdbt->bindParam(1, $keywordsLdbt);
        $stmtLdbt->bindParam(2, $keywordsLdbt);
        $stmtLdbt->bindParam(3, $keywordsLdbt);
        
        $stmtLdbt->execute();
        return $stmtLdbt;
    }
}
?>