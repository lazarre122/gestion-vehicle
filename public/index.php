<?php

require_once "../core/config/Database.php";
require_once "../app/models/User.php";
require_once "../app/models/client.php";

$db = (new Database())->getConnection();
$user = new User($db);


echo "Projet WAMP lancé avec succès 🚀";
