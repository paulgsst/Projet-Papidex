<?php
header("Content-Type:application/json;charset=utf-8");

function repondre($donnees, $status=200){
    http_response_code($status);
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE);
    exit;
}

function lirePokemon() {
    $data = json_decode(file_get_contents('php://input'), true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
        repondre(['erreur' => 'JSON invalide'], 400);
    }
    $champs = ['numero', 'nom', 'type1', 'image', 'taille',
    'poids', 'pv', 'attaque', 'defense'];
    foreach ($champs as $champ) {
        if (!isset($data[$champ])) {
            repondre(['erreur' => 'Champ manquant : ' . $champ], 400);
        }
    }
    if (!is_int($data['numero']) || $data['numero'] < 0) {
        repondre(['erreur' => 'Numéro invalide'], 400);
    }
    if (!is_int($data['pv']) || $data['pv'] <= 0) {
        repondre(['erreur' => 'PV invalide'], 400);
    }
    if (!is_int($data['attaque']) || $data['attaque'] <= 0) {
        repondre(['erreur' => 'Attaque invalide'], 400);
    }
    if (!is_int($data['defense']) || $data['defense'] <= 0) {
        repondre(['erreur' => 'Défense invalide'], 400);
    }
    if (!is_string($data['nom']) || trim($data['nom']) === '' || mb_strlen($data['nom'])>100) {
        repondre(['erreur' => 'Nom invalide'], 400);
    }
    if (!is_string($data['type1']) || trim($data['type1']) === '' || mb_strlen($data['type1'])>50) {
        repondre(['erreur' => 'Type1 invalide'], 400);
    }   
    if (!is_null($data['type2']) && (!is_string($data['type2']) || trim($data['type2']) === '' || mb_strlen($data['type2'])>50)) {
        repondre(['erreur' => 'Type2 invalide'], 400);
    }
    if (!is_string($data['image']) || trim($data['image']) === '' || mb_strlen($data['image'])>255 || !($data['image'].include('images/'))) {
        repondre(['erreur' => 'Image invalide'], 400);
    }
    if (!is_int($data['taille']) && !is_float($data['taille'])){
        repondre(['erreur' => 'Taille invalide'], 400);
    }
    if (!is_int($data['poids']) & !is_float($data['poids'])){
        repondre(['erreur' => 'Poids invalide'], 400);
    }
    return $data;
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
    if(!header('Allow: GET, POST, PUT, DELETE')){;
    repondre(['erreur' => 'Méthode non autorisée'], 405);
    }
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
 if ($methode === 'POST') {
 if ($id !== null) {
 repondre(['erreur' => 'POST sans id'], 400);
 }
 $data = lirePokemon();
 $sql = 'INSERT INTO pokedex
 (numero, nom, type1, type2 , image, taille, poids, pv, attaque, defense)
 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
 $stmt = $pdo->prepare($sql);
 // Compléter les paramètres dans l’ordre exact des colonnes.
 $stmt->execute([
 $data['numero'], $data['nom'], $data['type1'], 
 $data['type2'], $data['image'], $data['taille'], 
 $data['poids'], $data['pv'], $data['attaque'], $data['defense']
 ]);
 repondre($data, 201);
}

if ($methode === 'PUT') {
 // À compléter : contrôles de l’URL, du JSON et de l’existence.
if ($id === null) 
    {
    repondre(['erreur' => 'PUT sans id'], 400);
    }
 $data=lirePokemon();
 if ($data['numero'] !== $id) 
    {
    repondre(400);
    }
if($id===null){
        $requete = $pdo->query("SELECT * FROM pokedex ORDER BY numero");
        repondre($requete->fetchAll());
    }

 $sql = 'UPDATE pokedex SET nom = ?, type1 = ?, type2 = ?, image = ?,
 taille = ?, poids = ?, pv = ?, attaque = ?, defense = ?
 WHERE numero = ?';
 $stmt = $pdo->prepare($sql);
 $stmt->execute([
 $data['nom'], $data['type1'], $data['type2'], $data['image'], $data['taille'], $data['poids'], $data['pv'], $data['attaque'], $data['defense'], $data['numero'] 
 // Compléter : taille, poids, pv, attaque, defense, puis $id.
 ]);
 repondre($data, 200);
}

if ($methode === 'DELETE') {
 if ($id === null) {
 repondre(['erreur' => 'Numéro obligatoire'], 400);
 }
 $stmt = $pdo->prepare('DELETE FROM pokedex WHERE numero = ?');
 $stmt->execute([$id]);
 // À compléter : si rowCount() vaut 0, renvoyer 404.
 if($stmt->rowCount() === 0){
    repondre(['erreur' => 'Aucun ID correspondant dans la base de données'], 404);
 }
 repondre(['message' => 'Pokémon supprimé'], 200);
}




} catch (PDOException $e) {
 error_log($e->getMessage());
 repondre(['erreur' => $e], 500);
}

