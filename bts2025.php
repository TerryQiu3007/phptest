<?php 

//affichage
echo "Hello, BTS 2025!\n";
print("hi BTS 2025!\n");

//variables
$nom = "Dupont";
$prenom = "Jean";
$age = 18;
$estEtudiant = true;
$notes = [15, 18, 12, 14];

//affichage des variables et concathénation
echo "Nom: " . $nom . ", Prénom: " . $prenom . ", Âge: " . $age."\n";
echo "L'age de l'utilisateur est de ".$age." ans\n";

//strings int float bool array object
/* 
--string-- $userName = "Jean";
int $userAge = 20;
float $userHeight = 1.75;
bool $isStudent = true;
array $userGrades = [15, 18, 12];
object $user = (object) ['name' => 'Jean', 'age' => 20];
*/


//déclaration d'un tableau (array) autocrementé
//$ListUsers = array("John", "Jane", "Doe");
$ListUsers = ["John", "Jane", "Doe"];
//echo $ListUsers[1]."/n";//Jane

//Param 1 Tableau, as chaque ligne, injecte la ligne dans la variable $name
//les variables $id et $name sont créées automatiquement par le foreach et on peut nommés comme on veut
echo "foreach\n";
foreach ($ListUsers as $id => $name) {
    echo "mon nom est : ".$name."et mon id est : ".$id."\n";
}

//for (initialisation; condition; incrémentation)
echo "for\n";
$nbLigneTab = count($ListUsers);
for ($ListeCount = 0; $ListeCount < $nbLigneTab; $ListeCount++) {

    echo "mon nom est : ".$ListUsers[$ListeCount]."et mon id est : ".$ListeCount."\n";
}
//while Param 1 condition de sortie
//Danger boucle infinie
$ListeCount = 0;
while ($ListeCount < $nbLigneTab) {
    echo "mon nom est : ".$ListUsers[$ListeCount]."et mon id est : ".$ListeCount."\n";
    $ListeCount++;
}

// Requête SQL SELECT * FROM users WHERE role = 'admin'
$userAdmin = [
    100 =>["nom" => "Thibault", "age" => 25, "role" => "admin"],
    0 =>["nom" => "Pablo", "age" => 19, "role" => "admin"],
    1 =>["nom" => "Jean", "age" => 22, "role" => "user"],
    3 =>["nom" => "Alice", "age" => 20, "role" => "admin"]
];

foreach ($userAdmin as $TabAdmin) {
    foreach($TabAdmin as $user){
        echo $user["nom"]." ".$user["age"]." ".$user["role"]."\n";
    }
}
?>