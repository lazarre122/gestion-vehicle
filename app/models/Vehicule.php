<?php

class Vehicule
{
    private $conn;
    private $table = "vehicules";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // ➕ Ajouter un véhicule
    public function create($user_id, $marque, $modele, $annee, $immatriculation, $couleur, $prix_jour)
    {
        $sql = "INSERT INTO {$this->table}
                (user_id, marque, modele, annee, immatriculation, couleur, prix_jour)
                VALUES (:user_id, :marque, :modele, :annee, :immatriculation, :couleur, :prix_jour)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            'user_id' => $user_id,
            'marque' => $marque,
            'modele' => $modele,
            'annee' => $annee,
            'immatriculation' => $immatriculation,
            'couleur' => $couleur,
            'prix_jour' => $prix_jour
        ]);
    }

    // 📄 Tous les véhicules
    public function getAll()
    {
        $sql = "SELECT v.*, u.nom AS responsable
                FROM {$this->table} v
                JOIN users u ON v.user_id = u.id
                ORDER BY v.id DESC";

        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // 🔍 Véhicule par ID
    public function getById($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ✏️ Modifier
    public function update($id, $marque, $modele, $annee, $immatriculation, $couleur, $prix_jour, $statut)
    {
        $sql = "UPDATE {$this->table}
                SET marque=:marque, modele=:modele, annee=:annee,
                    immatriculation=:immatriculation, couleur=:couleur,
                    prix_jour=:prix_jour, statut=:statut
                WHERE id=:id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'marque' => $marque,
            'modele' => $modele,
            'annee' => $annee,
            'immatriculation' => $immatriculation,
            'couleur' => $couleur,
            'prix_jour' => $prix_jour,
            'statut' => $statut
        ]);
    }

    // 🗑️ Supprimer
    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}
