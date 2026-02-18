<?php

class User
{
    private $conn;
    private $table = "users";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // ➕ Créer un utilisateur
    public function create($nom, $email, $password, $role = 'agent')
    {
        $sql = "INSERT INTO {$this->table} (nom, email, mot_de_passe, role)
                VALUES (:nom, :email, :password, :role)";

        $stmt = $this->conn->prepare($sql);

        $hash = password_hash($password, PASSWORD_DEFAULT);

        return $stmt->execute([
            'nom' => $nom,
            'email' => $email,
            'password' => $hash,
            'role' => $role
        ]);
    }

    // 🔐 Connexion utilisateur
    public function login($email, $password)
    {
        $sql = "SELECT * FROM {$this->table} WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['email' => $email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['mot_de_passe'])) {
            return $user;
        }

        return false;
    }

    // 📄 Tous les utilisateurs
    public function getAll()
    {
        $sql = "SELECT id, nom, email, role, created_at FROM {$this->table}";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // 🔍 Un utilisateur
    public function getById($id)
    {
        $sql = "SELECT id, nom, email, role FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ✏️ Mise à jour
    public function update($id, $nom, $email, $role)
    {
        $sql = "UPDATE {$this->table}
                SET nom = :nom, email = :email, role = :role
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'nom' => $nom,
            'email' => $email,
            'role' => $role
        ]);
    }

    // 🔑 Modifier mot de passe
    public function updatePassword($id, $password)
    {
        $sql = "UPDATE {$this->table} SET mot_de_passe = :password WHERE id = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ]);
    }

    // 🗑️ Supprimer
    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}
