<?php

class Location
{
    private $conn;
    private $table = "locations";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function create($client_id, $vehicule_id, $date_debut, $date_fin, $prix_total)
    {
        $sql = "INSERT INTO {$this->table}
                (client_id, vehicule_id, date_debut, date_fin, prix_total)
                VALUES (:client_id, :vehicule_id, :date_debut, :date_fin, :prix_total)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            'client_id' => $client_id,
            'vehicule_id' => $vehicule_id,
            'date_debut' => $date_debut,
            'date_fin' => $date_fin,
            'prix_total' => $prix_total
        ]);
    }

    public function getAll()
    {
        $sql = "SELECT l.*, c.nom AS client, v.marque, v.modele
                FROM {$this->table} l
                JOIN clients c ON l.client_id = c.id
                JOIN vehicules v ON l.vehicule_id = v.id
                ORDER BY l.id DESC";

        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatut($id, $statut)
    {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET statut=:statut WHERE id=:id");
        return $stmt->execute(['id'=>$id, 'statut'=>$statut]);
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id=:id");
        return $stmt->execute(['id'=>$id]);
    }
}
