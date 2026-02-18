<?php
// config/database.php
class database{
    private $host="localhost";
    private $db_name ="gestion_stock";
    private $username="root";
    private $password="";
    public $conn;

    public function get connection(){
        $this->conn=null;
        try{
            $this->conn=new
            PDO("mysql:host= ." $this->host)
        }
    }
}