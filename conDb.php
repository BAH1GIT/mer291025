<?php

try {
    $db = new PDO('mysql:host=localhost;dbname=mer291025','root','');
    $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    echo'connexion reussie !';  
} catch (\PDOException $e) {
    echo 'echec de connexion'. $e->getMessage() .'';
    die();
}