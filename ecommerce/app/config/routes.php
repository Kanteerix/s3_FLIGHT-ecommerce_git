<?php 

$router->get('/', function () {
    // 1. Récupérer les catégories (adapte selon ton modèle / ta connexion)
    $cats = liste_categories();

    // 2. Rendre les morceaux et le layout
    Flight::render('partials/header', ['categories' => $cats], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render('home', [], 'contenu');
    Flight::render('layout', ['titre' => 'Accueil']);
});