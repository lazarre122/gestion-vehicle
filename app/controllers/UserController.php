<?php

require_once '../models/User.php';

class UserController
{
    private $model;

    public function __construct($db)
    {
        $this->model = new User($db);
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            return $this->model->create(
                $_POST['nom'],
                $_POST['email'],
                $_POST['password'],
                $_POST['role']
            );
        }
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = $this->model->login($_POST['email'], $_POST['password']);
            if ($user) {
                session_start();
                $_SESSION['user'] = $user;
                header('Location: dashboard.php');
                exit;
            }
            return false;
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
                $_POST['email'],
                $_POST['role']
            );
        }
    }

    public function delete($id)
    {
        return $this->model->delete($id);
    }
}
