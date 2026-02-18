<?php

require_once '../models/Vehicule.php';

class VehiculeController
{
    private $model;

    public function __construct($db)
    {
        $this->model = new Vehicule($db);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->model->create(
                $_POST['user_id'],
                $_POST['marque'],
                $_POST['modele'],
                $_POST['annee'],
                $_POST['immatriculation'],
                $_POST['couleur'],
                $_POST['prix_jour']
            );
        }
    }

    public function index()
    {
        return $this->model->getAll();
    }

    public function show($id)
    {
        return $this->model->getById($id);
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->model->update(
                $_POST['id'],
                $_POST['marque'],
                $_POST['modele'],
                $_POST['annee'],
                $_POST['immatriculation'],
                $_POST['couleur'],
                $_POST['prix_jour'],
                $_POST['statut']
            );
        }
    }

    public function delete($id)
    {
        return $this->model->delete($id);
    }
}
