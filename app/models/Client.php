<?php

class Client
{
    private $conn;
    private $table = "clients";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function create($nom, $prenom, $telephone, $email, $adresse)
    {
        $sql = "INSERT INTO {$this->table}
                (nom, prenom, telephone, email, adresse)
                VALUES (:nom, :prenom, :telephone, :email, :adresse)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'telephone' => $telephone,
            'email' => $email,
            'adresse' => $adresse
        ]);
    }

    public function getAll()
    {
        return $this->conn->query("SELECT * FROM {$this->table} ORDER BY id DESC")
                          ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id=:id");
        $stmt->execute(['id'=>$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $nom, $prenom, $telephone, $email, $adresse)
    {
        $sql = "UPDATE {$this->table}
                SET nom=:nom, prenom=:prenom, telephone=:telephone,
                    email=:email, adresse=:adresse
                WHERE id=:id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'nom' => $nom,
            'prenom' => $prenom,
            'telephone' => $telephone,
            'email' => $email,
            'adresse' => $adresse
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id=:id");
        return $stmt->execute(['id'=>$id]);
    }
}
