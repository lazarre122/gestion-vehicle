<?php

require_once '../models/Location.php';

class LocationController
{
    private $model;

    public function __construct($db)
    {
        $this->model = new Location($db);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->model->create(
                $_POST['client_id'],
                $_POST['vehicule_id'],
                $_POST['date_debut'],
                $_POST['date_fin'],
                $_POST['prix_total']
            );
        }
    }

    public function index()
    {
        return $this->model->getAll();
    }

    public function updateStatut()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->model->updateStatut(
                $_POST['id'],
                $_POST['statut']
            );
        }
    }

    public function delete($id)
    {
        return $this->model->delete($id);
    }
}
