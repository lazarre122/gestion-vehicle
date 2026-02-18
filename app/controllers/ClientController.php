<?php

require_once '../models/Client.php';

class ClientController
{
    private $model;

    public function __construct($db)
    {
        $this->model = new Client($db);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->model->create(
                $_POST['nom'],
                $_POST['prenom'],
                $_POST['telephone'],
                $_POST['email'],
                $_POST['adresse']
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
                $_POST['nom'],
                $_POST['prenom'],
                $_POST['telephone'],
                $_POST['email'],
                $_POST['adresse']
            );
        }
    }

    public function delete($id)
    {
        return $this->model->delete($id);
    }
}
