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
 if($methode==="GET"){
    if($id===null){
        $requete = $pdo->query("SELECT * FROM pokedex ORDER BY numero");
        repondre($requete->fetchAll());
    }
    $requete = $pdo->prepare('SELECT * FROM pokedex WHERE numero =?');
    $requete->execute([$id]);
    $pokemon = $requete->fetch();
    if($pokemon === false){
        repondre(['erreur' => "Numéro de pokémon introuvable"], 404);
    }
    repondre($pokemon);
 }
} catch (PDOException $e) {
 error_log($e->getMessage());
 repondre(['erreur' => $e], 500);
}

header('Allow: GET');
repondre(['erreur' => 'Méthode non autorisée'], 405);
