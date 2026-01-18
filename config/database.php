<?php
class DatabaseLdbt{
    private $host = "127.0.0.1";
    private $db_name = "api_db_ldbt";
    private $username = "root";
    private $password = "123456";
    public $connLdbt;

    public function getConnectionLdbt(){
        $this->connLdbt = null;
        try{
            $this->connLdbt = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->connLdbt->exec("set names utf8");
        }catch(PDOException $exception){
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->connLdbt;
    }
}
?>