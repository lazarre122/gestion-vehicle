<?php
class database{
    private $host ="local host";
    private $db_name ="gestion_transport";
    private $username="root";
    private $password="";
    
    public $conn;

    public function getconnection(){
         $this->conn = null;
         try{
            $this->conn=new 
            PDO("mysql:host" .$this->host .";dbname=".$this->db_name,$this->username,$this->password);
            $this->conn->set
            Attribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
            {
                catch(PDOException $exception)
            }
            echo "Erreur de connexion:" .$exception->getMessage();
            {
             return $this->conn;   
            }
         }
    }

}
    ?>
