<?php
header("Content-Type:application/json;charset=utf-8");

function repondre($donnees, $status=200){
    http_response_code($status);
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE);
    exit;
}

$methode = $_SERVER['REQUEST_METHOD'];
$id = null;
if (isset($_GET['id'])) {
 $id = filter_var($_GET['id'], FILTER_VALIDATE_INT,
 ['options' => ['min_range' => 1]]);
 if ($id === false) {
 repondre(['erreur' => 'Numéro invalide'], 400);
 }
}

try {
 require __DIR__ . '/connexion.php';
 $requete = "SELECT * FROM pokemon";
} catch (PDOException $e) {
 error_log($e->getMessage());
 repondre(['erreur' => 'Erreur serveur'], 500);
}


if ($methode === 'GET') {
 if ($id === null) {
 repondre($pokemons);
 }
 foreach ($pokemons as $pokemon) {
    if ($pokemon['numéro'] === $id){
        repondre($pokemon);
    }
 }
 repondre(['erreur' => 'Pokémon introuvable'], 404);
}
header('Allow: GET');
repondre(['erreur' => 'Méthode non autorisée'], 405);

?>