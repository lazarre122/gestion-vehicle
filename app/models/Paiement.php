<?php

class Paiement
{
    private $conn;
    private $table = "paiements";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function create($location_id, $montant, $mode_paiement)
    {
        $sql = "INSERT INTO {$this->table}
                (location_id, montant, mode_paiement)
                VALUES (:location_id, :montant, :mode_paiement)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            'location_id' => $location_id,
            'montant' => $montant,
            'mode_paiement' => $mode_paiement
        ]);
    }

    public function getAll()
    {
        $sql = "SELECT p.*, l.id AS location_ref, c.nom AS client
                FROM {$this->table} p
                JOIN locations l ON p.location_id = l.id
                JOIN clients c ON l.client_id = c.id
                ORDER BY p.id DESC";

        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id=:id");
        return $stmt->execute(['id'=>$id]);
    }
}
