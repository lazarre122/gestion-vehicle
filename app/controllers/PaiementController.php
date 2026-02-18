<?php

require_once '../models/Paiement.php';

class PaiementController
{
    private $model;

    public function __construct($db)
    {
        $this->model = new Paiement($db);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->model->create(
                $_POST['location_id'],
                $_POST['montant'],
                $_POST['mode_paiement']
            );
        }
    }

    public function index()
    {
        return $this->model->getAll();
    }

    public function delete($id)
    {
        return $this->model->delete($id);
    }
}
