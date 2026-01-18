<?php
class CategoryLdbt{
    private $connLdbt;
    public $idLdbt;
    public $nameLdbt;
    public $descriptionLdbt;
    public $createdLdbt;
    public $modifiedLdbt;

    public function __construct($dbLdbt){
        $this->connLdbt = $dbLdbt;
    }

    // a. Read all categories
    function readallLdbt(){
        $queryLdbt = "SELECT id, name, description, created, modified 
                     FROM categories 
                     ORDER BY created DESC";
        
        $stmtLdbt = $this->connLdbt->prepare($queryLdbt);
        $stmtLdbt->execute();
        return $stmtLdbt;
    }

    // b. Read one category
    function readOneLdbt(){
        $queryLdbt = "SELECT id, name, description, created, modified 
                     FROM categories 
                     WHERE id = ? 
                     LIMIT 0,1";
        
        $stmtLdbt = $this->connLdbt->prepare($queryLdbt);
        $stmtLdbt->bindParam(1, $this->idLdbt);
        $stmtLdbt->execute();
        
        $rowLdbt = $stmtLdbt->fetch(PDO::FETCH_ASSOC);
        if($rowLdbt){
            $this->nameLdbt = $rowLdbt['name'];
            $this->descriptionLdbt = $rowLdbt['description'];
            $this->createdLdbt = $rowLdbt['created'];
            $this->modifiedLdbt = $rowLdbt['modified'];
        }
    }

    // c. Create category
    function createLdbt(){
        $queryLdbt = "INSERT INTO categories 
                     SET name=:nameLdbt, 
                         description=:descriptionLdbt, 
                         created=:createdLdbt";
        
        $stmtLdbt = $this->connLdbt->prepare($queryLdbt);
        
        $this->nameLdbt = htmlspecialchars(strip_tags($this->nameLdbt));
        $this->descriptionLdbt = htmlspecialchars(strip_tags($this->descriptionLdbt));
        $this->createdLdbt = htmlspecialchars(strip_tags($this->createdLdbt));
        
        $stmtLdbt->bindParam(":nameLdbt", $this->nameLdbt);
        $stmtLdbt->bindParam(":descriptionLdbt", $this->descriptionLdbt);
        $stmtLdbt->bindParam(":createdLdbt", $this->createdLdbt);
        
        if($stmtLdbt->execute()){
            return true;
        }
        return false;
    }

    // d. Update category
    function updateLdbt(){
        $queryLdbt = "UPDATE categories 
                     SET name = :nameLdbt, 
                         description = :descriptionLdbt
                     WHERE id = :idLdbt";
        
        $stmtLdbt = $this->connLdbt->prepare($queryLdbt);
        
        $this->nameLdbt = htmlspecialchars(strip_tags($this->nameLdbt));
        $this->descriptionLdbt = htmlspecialchars(strip_tags($this->descriptionLdbt));
        $this->idLdbt = htmlspecialchars(strip_tags($this->idLdbt));
        
        $stmtLdbt->bindParam(':nameLdbt', $this->nameLdbt);
        $stmtLdbt->bindParam(':descriptionLdbt', $this->descriptionLdbt);
        $stmtLdbt->bindParam(':idLdbt', $this->idLdbt);
        
        if($stmtLdbt->execute()){
            return true;
        }
        return false;
    }

    // e. Delete category
    function deleteLdbt(){
        $queryLdbt = "DELETE FROM categories WHERE id = ?";
        $stmtLdbt = $this->connLdbt->prepare($queryLdbt);
        $this->idLdbt = htmlspecialchars(strip_tags($this->idLdbt));
        $stmtLdbt->bindParam(1, $this->idLdbt);
        
        if($stmtLdbt->execute()){
            return true;
        }
        return false;
    }

    // f. Read paging
    public function readPagingLdbt($from_record_numLdbt, $records_per_pageLdbt){
        $queryLdbt = "SELECT id, name, description, created, modified 
                     FROM categories 
                     ORDER BY created DESC
                     LIMIT ?, ?";
        
        $stmtLdbt = $this->connLdbt->prepare($queryLdbt);
        $stmtLdbt->bindParam(1, $from_record_numLdbt, PDO::PARAM_INT);
        $stmtLdbt->bindParam(2, $records_per_pageLdbt, PDO::PARAM_INT);
        $stmtLdbt->execute();
        return $stmtLdbt;
    }

    // g. Count categories
    public function countLdbt(){
        $queryLdbt = "SELECT COUNT(*) as total_rows FROM categories";
        $stmtLdbt = $this->connLdbt->prepare($queryLdbt);
        $stmtLdbt->execute();
        $rowLdbt = $stmtLdbt->fetch(PDO::FETCH_ASSOC);
        return $rowLdbt['total_rows'];
    }

    // h. Search categories
    function searchLdbt($keywordsLdbt){
        $queryLdbt = "SELECT id, name, description, created, modified 
                     FROM categories 
                     WHERE name LIKE ? OR description LIKE ?
                     ORDER BY created DESC";
        
        $stmtLdbt = $this->connLdbt->prepare($queryLdbt);
        $keywordsLdbt = htmlspecialchars(strip_tags($keywordsLdbt));
        $keywordsLdbt = "%{$keywordsLdbt}%";
        
        $stmtLdbt->bindParam(1, $keywordsLdbt);
        $stmtLdbt->bindParam(2, $keywordsLdbt);
        
        $stmtLdbt->execute();
        return $stmtLdbt;
    }
}
?>