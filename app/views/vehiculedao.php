<?php
require_once__DIR__ .'/../config/database.php';

class vehiculeDAO{
    private $db;
public function__construct(){
    $database=new database();
    $this->db=
    $database->getconnection();
}
// lire(list)
public function getALL(){
    $query="SELECT* FROM vehicules";
    $stmt =
$this->db->prepare($query) ;
$stmt->execute() ;
return 
$stmt->fetchALL(PDO::FETCH_ASSOC);

}
//creer (create)
public function add($model,$plaque,$statut){
    $query="INSERT INTO Vehicules(mmodele,plaque,statut)VALUES(:modele, :plaque, :statut)";
    $stmt=
    $this->db->prepare($query);
    return $stmt->execute(['modele'=>$modele,'plaque'=>$plaque,'statut'=>$statut]);
    }
    //supprimer (delete)
    public function delete($id){
        $query="DELETE FROM Vehicules WHERE id= :id";
        $stmt=
        $this->db->prepare($query);
        return $stmt->execute(['id'=>$id]);
    }
}
?>