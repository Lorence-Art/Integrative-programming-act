<?php
class UserLdbt{
    private $connLdbt;
    public $idLdbt;
    public $User_NameLdbt;
    public $Last_NameLdbt;
    public $First_NameLdbt;
    public $Middle_NameLdbt;
    public $GenderLdbt;
    public $User_Type_IdLdbt;
    public $Email_AddressLdbt;
    public $PasswordLdbt;

    public function __construct($dbLdbt){
        $this->connLdbt = $dbLdbt;
    }

    // Check if given user exists in the database
    function userExistLdbt(){
        $queryLdbt = "SELECT * FROM tbluser WHERE User_Name=? AND Password=?";
        $stmtLdbt = $this->connLdbt->prepare($queryLdbt);
        
        $this->User_NameLdbt = htmlspecialchars(strip_tags($this->User_NameLdbt));
        $this->PasswordLdbt = htmlspecialchars(strip_tags($this->PasswordLdbt));
        
        $stmtLdbt->bindParam(1, $this->User_NameLdbt);
        $stmtLdbt->bindParam(2, $this->PasswordLdbt);
        $stmtLdbt->execute();
        
        $numLdbt = $stmtLdbt->rowCount();
        
        if($numLdbt > 0){
            $rowLdbt = $stmtLdbt->fetch(PDO::FETCH_ASSOC);
            $this->idLdbt = $rowLdbt['id'];
            $this->User_NameLdbt = $rowLdbt['User_Name'];
            $this->First_NameLdbt = $rowLdbt['First_Name'];
            $this->Last_NameLdbt = $rowLdbt['Last_Name'];
            $this->Middle_NameLdbt = $rowLdbt['Middle_Name'];
            $this->GenderLdbt = $rowLdbt['Gender'];
            $this->User_Type_IdLdbt = $rowLdbt['User_Type_Id'];
            $this->Email_AddressLdbt = $rowLdbt['Email_Address'];
            $this->PasswordLdbt = $rowLdbt['Password'];
            return true;
        }
        return false;
    }
}
?>